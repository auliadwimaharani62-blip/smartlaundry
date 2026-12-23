<?php

use App\Http\Controllers\Api\SmartLaundryApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SmartLaundry
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Endpoint Publik API
Route::post('/login', [SmartLaundryApiController::class, 'login'])->name('api.login');
Route::get('/packages', [SmartLaundryApiController::class, 'packages'])->name('api.packages');

// Endpoint Terproteksi Laravel Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'message' => 'Data pengguna berhasil diambil.',
            'data' => $request->user(),
        ]);
    })->name('api.user');

    Route::post('/logout', [SmartLaundryApiController::class, 'logout'])->name('api.logout');
    Route::get('/transactions', [SmartLaundryApiController::class, 'transactions'])->name('api.transactions.index');
    Route::post('/transactions', [SmartLaundryApiController::class, 'storeTransaction'])->name('api.transactions.store');
});
