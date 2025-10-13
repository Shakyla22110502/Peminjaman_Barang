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

// --------------------
// AUTH (tanpa middleware)
// --------------------
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/reset-password', [ResetPasswordController::class, 'reset']);

Route::post('/register', [RegisterControllerApi::class, 'register']);
Route::post('/login', [LoginControllerApi::class, 'login']);

// --------------------
// AUTHENTICATED ROUTES
// --------------------
Route::middleware('auth:api')->group(function () {

    // Current user
    Route::get('/me', function (Request $request) {
        return response()->json(['user' => $request->user()]);
    });

    // Dashboard
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Dashboard data']);
    });

    // --- ROUTE TERBUKA UNTUK SEMUA USER LOGIN ---
    Route::get('/roles', [RoleController::class, 'index']);
    Route::get('/roles/only-names', [RoleController::class, 'onlyNames']);
    Route::get('/permissions', [PermissionController::class, 'index']);
    Route::get('/items', [ItemControllerApi::class, 'index']);
    Route::get('/rooms', [RoomControllerApi::class, 'index']);
    Route::get('/room-loans', [RoomLoanControllerApi::class, 'index']);
    Route::get('/locations', [LocationController::class, 'index']);
    Route::get('/borrowings', [BorrowingControllerApi::class, 'PublicIndex']);
    Route::get('/weekly-room-loans', [WeeklyRoomLoanController::class, 'index']);
    Route::get('/weekly-room-loans/{id}', [WeeklyRoomLoanController::class, 'show']);

    // Tambahkan CRUD agar tidak error 405
    Route::post('/weekly-room-loans', [WeeklyRoomLoanController::class, 'store']);
    Route::put('/weekly-room-loans/{id}', [WeeklyRoomLoanController::class, 'update']);
    Route::delete('/weekly-room-loans/{id}', [WeeklyRoomLoanController::class, 'destroy']);

    // --- ADMIN ONLY (menggunakan izin Spatie Permission) ---
    Route::middleware('can:manage users')->group(function () {
        Route::apiResource('users', UserControllerApi::class);
    });

    Route::middleware('can:manage roles')->group(function () {
        Route::apiResource('roles', RoleController::class)->except(['index']);
    });

    Route::middleware('can:manage permissions')->group(function () {
        Route::apiResource('permissions', PermissionController::class)->except(['index']);
    });

    Route::middleware('can:manage items')->group(function () {
        Route::apiResource('items', ItemControllerApi::class)->except(['index']);
    });

    Route::middleware('can:manage borrowing')->group(function () {
        Route::apiResource('borrowings', BorrowingControllerApi::class)->except(['PublicIndex']);
    });

    Route::middleware('can:manage locations')->group(function () {
        Route::apiResource('locations', LocationController::class)->except(['index']);
    });
});

// --------------------
// PUBLIC ROUTES
// --------------------
Route::get('/autocomplete-email', [PublicBorrowingControllerApi::class, 'autocompleteEmail']);
Route::get('/borrowings/user/{id}', [PublicBorrowingControllerApi::class, 'userBorrowings']);
Route::get('/room-loans/check-availability', [RoomLoanControllerApi::class, 'checkAvailability']);
Route::get('/public/items', [ItemControllerApi::class, 'publicIndex']);
Route::post('/public/borrowings', [PublicBorrowingControllerApi::class, 'publicStore']);
Route::get('/users/by-code/{code}', [UserControllerApi::class, 'getByCode']);
Route::post('/public/return-item', [BorrowingControllerApi::class, 'returnItem']);
Route::get('/users/by-code/{code}', [UserControllerApi::class, 'getByCode']);
Route::get('/users/by-nfc/{code_nfc}', [UserControllerApi::class, 'getByNFC']);
Route::get('/public/borrowings/by-code/{code}', [PublicBorrowingControllerApi::class, 'userBorrowingsByCode']);
Route::get('/public/borrowings/by-nfc/{code_nfc}', [PublicBorrowingControllerApi::class, 'userBorrowingsByNFC']);
Route::put('/borrowings/{id}/approve', [BorrowingControllerApi::class, 'approve']);
Route::put('/borrowings/{id}/reject', [BorrowingControllerApi::class, 'reject']);
Route::get('/validate-secret', [LocationController::class, 'validateSecret']);
