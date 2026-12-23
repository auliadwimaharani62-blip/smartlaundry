<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\PackageController as KasirPackageController;
use App\Http\Controllers\Kasir\TransactionController as KasirTransactionController;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SmartLaundry
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isKasir()
            ? redirect()->route('kasir.dashboard')
            : redirect()->route('pelanggan.dashboard');
    }

    $packages = Package::orderBy('price')->get();

    return view('welcome', compact('packages'));
})->name('home');

// Autentikasi (Login, Register & Lupa Password)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/lupa-password', [AuthController::class, 'showForgotForm'])->name('password.help');
    Route::post('/lupa-password', [AuthController::class, 'resetPasswordDirect'])->name('password.directReset');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Portal Pelanggan (Hanya Create & Read)
Route::middleware(['auth', 'role:customer'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get('/dashboard', [CustomerOrderController::class, 'index'])->name('dashboard');
        Route::post('/orders', [CustomerOrderController::class, 'store'])->name('orders.store');
    });

// Dashboard Kasir (CRUD Operasional Penuh)
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

        Route::resource('packages', KasirPackageController::class)->except(['show']);

        Route::get('/transactions', [KasirTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}/edit', [KasirTransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [KasirTransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [KasirTransactionController::class, 'destroy'])->name('transactions.destroy');
    });
