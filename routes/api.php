<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\LoginControllerApi;
use App\Http\Controllers\RegisterControllerApi;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserControllerApi;
use App\Http\Controllers\ItemControllerApi;
use App\Http\Controllers\BorrowingControllerApi;
use App\Http\Controllers\RoomControllerApi;
use App\Http\Controllers\RoomLoanControllerApi;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PublicBorrowingControllerApi;
use App\Http\Controllers\WeeklyRoomLoanController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| File ini berisi seluruh endpoint API yang digunakan oleh aplikasi.
| Pastikan custom route selalu diletakkan di atas apiResource() untuk
| menghindari konflik dengan route dinamis bawaan Laravel.
|
*/

// ==============================
// AUTH ROUTES (TANPA MIDDLEWARE)
// ==============================
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/reset-password', [ResetPasswordController::class, 'reset']);
Route::post('/register', [RegisterControllerApi::class, 'register']);
Route::post('/login', [LoginControllerApi::class, 'login']);

// ==============================
// AUTHENTICATED ROUTES
// ==============================
Route::middleware('auth:api')->group(function () {

    // === USER AUTH INFO ===
    Route::get('/me', fn(Request $request) => response()->json(['user' => $request->user()]));
    Route::get('/dashboard', fn() => response()->json(['message' => 'Dashboard data']));

    // === ROUTE UMUM ===
    Route::get('/roles', [RoleController::class, 'index']);
    Route::get('/roles/only-names', [RoleController::class, 'onlyNames']);
    Route::get('/permissions', [PermissionController::class, 'index']);
    Route::get('/items', [ItemControllerApi::class, 'index']);
    Route::get('/rooms', [RoomControllerApi::class, 'index']);
    Route::get('/locations', [LocationController::class, 'index']);
    Route::get('/borrowings', [BorrowingControllerApi::class, 'PublicIndex']);

    // === ROOM LOANS (PRIVATE) ===
    Route::get('/room-loans', [RoomLoanControllerApi::class, 'index']);
    Route::post('/room-loans', [RoomLoanControllerApi::class, 'store']);
    Route::get('/room-loans/{id}', [RoomLoanControllerApi::class, 'show']);
    Route::put('/room-loans/{id}', [RoomLoanControllerApi::class, 'update']);
    Route::delete('/room-loans/{id}', [RoomLoanControllerApi::class, 'destroy']);

    // === WEEKLY ROOM LOANS ===
    Route::apiResource('/weekly-room-loans', WeeklyRoomLoanController::class);

    // === ADMIN ROLE BASE ===
    Route::middleware('can:manage users')->apiResource('users', UserControllerApi::class);
    Route::middleware('can:manage roles')->apiResource('roles', RoleController::class)->except(['index']);
    Route::middleware('can:manage permissions')->apiResource('permissions', PermissionController::class)->except(['index']);
    Route::middleware('can:manage items')->apiResource('items', ItemControllerApi::class)->except(['index']);
    Route::middleware('can:manage borrowing')->apiResource('borrowings', BorrowingControllerApi::class)->except(['PublicIndex']);
    Route::middleware('can:manage locations')->apiResource('locations', LocationController::class)->except(['index']);
});

// ==============================
// PUBLIC ROUTES
// ==============================

// === USERS ===
Route::get('/autocomplete-email', [PublicBorrowingControllerApi::class, 'autocompleteEmail']);
Route::get('/users/by-code/{code}', [UserControllerApi::class, 'getByCode']);
Route::get('/users/by-nfc/{code_nfc}', [UserControllerApi::class, 'getByNFC']);

// === PUBLIC BORROWINGS ===
Route::get('/borrowings/user/{id}', [PublicBorrowingControllerApi::class, 'userBorrowings']);
Route::get('/public/borrowings/by-code/{code}', [PublicBorrowingControllerApi::class, 'userBorrowingsByCode']);
Route::get('/public/borrowings/by-nfc/{code_nfc}', [PublicBorrowingControllerApi::class, 'userBorrowingsByNFC']);
Route::post('/public/borrowings', [PublicBorrowingControllerApi::class, 'publicStore']);
Route::post('/public/return-item', [BorrowingControllerApi::class, 'returnItem']);
Route::put('/borrowings/{id}/approve', [BorrowingControllerApi::class, 'approve']);
Route::put('/borrowings/{id}/reject', [BorrowingControllerApi::class, 'reject']);

// === PUBLIC ROOM LOANS ===
// ⚠️ Custom route harus di atas apiResource agar tidak bentrok!
Route::get('/room-loans/check-availability', [RoomLoanControllerApi::class, 'checkAvailability']);
Route::get('/room-loans/user/{userId}', [RoomLoanControllerApi::class, 'getByUser']);
Route::apiResource('room-loans', RoomLoanControllerApi::class);

// === PUBLIC ITEMS ===
Route::get('/public/items', [ItemControllerApi::class, 'publicIndex']);

// === VALIDASI LOKASI (QR/SECRET) ===
Route::get('/validate-secret', [LocationController::class, 'validateSecret']);
