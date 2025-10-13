<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserControllerApi extends Controller
{
    /**
     * Tampilkan semua user beserta role-nya
     */
    public function index()
    {
        $users = User::with('roles')->get();
        return response()->json(['data' => $users]);
    }

    /**
     * Tambah user baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'nullable|string|unique:users,phone',
            'password'  => 'required|string|min:6',
            'code'      => 'nullable|string|max:255',
            'code_nfc'  => 'nullable|string|max:255',
            'roles'     => 'array',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'code'      => $request->code,
            'code_nfc'  => $request->code_nfc,
            'password'  => Hash::make($request->password),
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return response()->json([
            'message' => 'User created successfully',
            'data' => $user->load('roles')
        ], 201);
    }

    /**
     * Detail user by ID
     */
    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return response()->json(['data' => $user]);
    }

    /**
     * Cari user berdasarkan kode NFC
     */
    public function getByNFC($code_nfc)
    {
        $user = User::where('code_nfc', $code_nfc)->first();

        if (!$user) {
            return response()->json(['message' => 'User dengan kode NFC ini tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'User ditemukan', 'user' => $user]);
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ✅ Validasi dengan pengecualian ID agar tidak bentrok saat edit
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'phone'     => 'nullable|string|unique:users,phone,' . $user->id,
            'password'  => 'nullable|string|min:6',
            'code'      => 'nullable|string|max:255',
            'code_nfc'  => 'nullable|string|max:255',
            'roles'     => 'array',
        ]);

        $user->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'code'      => $request->code,
            'code_nfc'  => $request->code_nfc,
        ]);

        // ✅ Update password hanya jika dikirim
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        // ✅ Sinkronkan role jika dikirim
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return response()->json([
            'message' => 'User berhasil diperbarui',
            'data' => $user->load('roles')
        ]);
    }

    /**
     * Hapus user
     */
   public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus']);
    }


    /**
     * Cari user berdasarkan kode unik (seperti ID card)
     */
    public function getByCode($code)
    {
        $user = User::where('code', $code)->first();

        if (!$user) {
            return response()->json(['message' => 'User dengan barcode ini tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'User ditemukan', 'user' => $user]);
    }

    /**
     * Ambil semua email yang valid
     */
    public function getEmails()
    {
        $emails = User::whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email');

        return response()->json($emails);
    }
}
