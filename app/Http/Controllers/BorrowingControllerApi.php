<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingRequest;
use App\Http\Resources\BorrowingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BorrowingControllerApi extends Controller
{
    /**
     * 🔹 Menampilkan semua data peminjaman (Admin)
     */
    public function index(): JsonResponse
    {
        $borrowings = Borrowing::with(['user', 'item'])->latest()->get();
        return response()->json([
            'data' => BorrowingResource::collection($borrowings)
        ]);
    }

    /**
     * 🔹 Menampilkan semua data peminjaman (untuk user publik)
     */
    public function publicIndex(): JsonResponse
    {
        $borrowings = Borrowing::with(['item'])->latest()->get();
        return response()->json([
            'data' => BorrowingResource::collection($borrowings)
        ]);
    }

    /**
     * 🔹 Peminjaman dari user (public)
     * Jika item butuh approval → pending
     * Jika tidak → langsung approved
     */
    public function publicStore(Request $request): JsonResponse
    {
        $request->validate([
            'user_code' => 'required|exists:users,code',
            'item_ids' => 'required|array|min:1',
            'item_ids.*' => 'exists:items,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $user = \App\Models\User::where('code', $request->user_code)->first();
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan.'], 404);
        }

        $borrowed = [];
        $skipped = [];

        foreach ($request->item_ids as $itemId) {
            $item = Item::find($itemId);

            if (!$item || !$item->is_active) {
                $skipped[] = [
                    'item_id' => $itemId,
                    'message' => 'Barang tidak ditemukan atau tidak aktif.'
                ];
                continue;
            }

            // Barang butuh approval
            if ($item->is_approval) {
                $borrowing = Borrowing::create([
                    'users_id' => $user->id,
                    'item_id' => $item->id,
                    'borrow_date' => $request->borrow_date,
                    'return_date' => $request->return_date,
                    'is_returned' => false,
                    'approval_status' => 'pending',
                ]);

                $borrowed[] = $borrowing;
                $skipped[] = [
                    'item_id' => $itemId,
                    'message' => 'Barang memerlukan persetujuan admin.'
                ];
                continue;
            }

            // Barang tidak tersedia
            if (!$item->is_available) {
                $skipped[] = [
                    'item_id' => $itemId,
                    'message' => 'Barang tidak tersedia.'
                ];
                continue;
            }

            // Barang langsung bisa dipinjam
            $borrowing = Borrowing::create([
                'users_id' => $user->id,
                'item_id' => $item->id,
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'is_returned' => false,
                'approval_status' => 'approved',
            ]);

            $item->update(['is_available' => false]);
            $borrowed[] = $borrowing;
        }

        return response()->json([
            'message' => count($borrowed)
                ? 'Peminjaman berhasil dicatat.'
                : 'Tidak ada barang yang berhasil dipinjam.',
            'borrowed_count' => count($borrowed),
            'skipped_items' => $skipped,
            'data' => $borrowed,
        ]);
    }

    /**
     * 🔹 Peminjaman dari admin/operator
     * Admin bisa langsung pinjamkan barang, tanpa approval
     */
    public function store(StoreBorrowingRequest $request): JsonResponse
    {
        $item = Item::findOrFail($request->item_id);

        if (!$item->is_available) {
            return response()->json([
                'message' => 'Item tidak tersedia untuk dipinjam.'
            ], 400);
        }

        // Admin bisa langsung pinjam meski is_approval = true
        $item->is_available = false;
        $item->save();

        $borrowing = Borrowing::create($request->validated());

        return response()->json([
            'message' => 'Peminjaman berhasil dibuat oleh admin.',
            'data' => new BorrowingResource($borrowing)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $borrowing = Borrowing::with(['user', 'item'])->findOrFail($id);
        return response()->json(new BorrowingResource($borrowing));
    }

    public function update(UpdateBorrowingRequest $request, $id): JsonResponse
    {
        $borrowing = Borrowing::with(['item', 'user'])->findOrFail($id);

        $originalApprovalStatus = $borrowing->approval_status;
        $originalIsReturned = $borrowing->is_returned;

        $borrowing->update($request->validated());

        // === 1. Jika status menjadi APPROVED ===
        if (
            $originalApprovalStatus !== Borrowing::STATUS_APPROVED &&
            $borrowing->approval_status === Borrowing::STATUS_APPROVED
        ) {
            if ($borrowing->item && $borrowing->item->is_available) {
                $borrowing->item->is_available = false;
                $borrowing->item->save();
            }
            $this->sendWebhookNotification($borrowing, 'Peminjaman barang Anda telah disetujui.');
        }

        // === 2. Jika status menjadi REJECTED ===
        if (
            $originalApprovalStatus !== Borrowing::STATUS_REJECTED &&
            $borrowing->approval_status === Borrowing::STATUS_REJECTED
        ) {
            $this->sendWebhookNotification($borrowing, 'Permintaan peminjaman barang Anda ditolak.');
        }

        // === 3. Jika dikembalikan ===
        if (!$originalIsReturned && $borrowing->is_returned) {
            if ($borrowing->item && !$borrowing->item->is_available) {
                $borrowing->item->is_available = true;
                $borrowing->item->save();
            }
        }

        $borrowing->load(['user', 'item']);

        return response()->json(new BorrowingResource($borrowing));
    }

    private function sendWebhookNotification(Borrowing $borrowing, string $message): void
    {
        try {
            Http::post('https://workflow.tiketux.id/webhook-test/3b6a443c-df0b-4dec-bad1-260f0cc389a7', [
                'user_email'   => $borrowing->user->email,
                'user_name'    => $borrowing->user->name,
                'item_name'    => $borrowing->item->name,
                'borrow_date'  => $borrowing->borrow_date,
                'return_date'  => $borrowing->return_date,
                'message'      => $message,
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal mengirim webhook ke n8n: " . $e->getMessage());
        }
    }

    public function destroy($id): JsonResponse
    {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->delete();
        return response()->json(['message' => 'Borrowing deleted successfully.']);
    }

    public function returnItem(Request $request): JsonResponse
    {
        $request->validate(['serial_code' => 'required|string']);
        $item = Item::where('serial_code', $request->serial_code)->first();

        if (!$item) return response()->json(['message' => 'Item tidak ditemukan.'], 404);
        if ($item->is_available) return response()->json(['message' => 'Barang ini sudah tersedia.'], 400);

        $borrowing = Borrowing::where('item_id', $item->id)
            ->where('is_returned', false)
            ->latest()
            ->first();

        if (!$borrowing) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan atau sudah dikembalikan.'], 404);
        }

        if ($borrowing->approval_status !== Borrowing::STATUS_APPROVED) {
            return response()->json(['message' => 'Barang belum disetujui, tidak dapat dikembalikan.'], 400);
        }

        $borrowing->is_returned = true;
        $borrowing->save();

        $item->is_available = true;
        $item->save();

        return response()->json([
            'message' => 'Barang berhasil dikembalikan.',
            'data' => ['item' => ['name' => $item->name]]
        ]);
    }

    public function approve($id): JsonResponse
    {
        $borrowing = Borrowing::with(['item', 'user'])->findOrFail($id);

        if ($borrowing->approval_status !== 'pending') {
            return response()->json(['message' => 'Peminjaman ini sudah diproses.'], 400);
        }

        $borrowing->approval_status = 'approved';
        $borrowing->save();

        if ($borrowing->item) {
            $borrowing->item->is_available = false;
            $borrowing->item->save();
        }

        $this->sendWebhookNotification($borrowing, "Peminjaman barang Anda telah disetujui.");

        return response()->json([
            'message' => 'Peminjaman disetujui.',
            'data' => new BorrowingResource($borrowing)
        ]);
    }

    public function reject($id): JsonResponse
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->approval_status !== 'pending') {
            return response()->json(['message' => 'Peminjaman ini sudah diproses.'], 400);
        }

        $borrowing->approval_status = 'rejected';
        $borrowing->save();

        return response()->json([
            'message' => 'Peminjaman ditolak.',
            'data' => new BorrowingResource($borrowing)
        ]);
    }

    public function userBorrowings($userId): JsonResponse
    {
        $borrowings = Borrowing::with(['user', 'item'])
            ->where('users_id', $userId)
            ->latest()
            ->get();

        return response()->json([
            'data' => BorrowingResource::collection($borrowings)
        ]);
    }
}
