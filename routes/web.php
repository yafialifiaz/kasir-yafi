<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/register', [AuthController::class, 'index'])->name('register.index');
    Route::get('/register/create', [AuthController::class, 'create'])->name('register.create');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
    Route::delete('/register/{user}', [AuthController::class, 'destroy'])->name('register.destroy');
    
    Route::post('/user/reset-password/{id}', [UserController::class, 'resetPassword'])->name('user.reset-password-default');
    Route::post('/user/reset-password-custom/{id}', [UserController::class, 'resetPasswordCustom'])->name('user.reset-password-custom');});
    Route::get('/user/reset-password-custom/{id}', [UserController::class, 'showResetPasswordForm'])->name('user.reset-password-custom-form');


Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('produk', ProdukController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('penjualan', PenjualanController::class);
    Route::resource('detailpenjualan', DetailPenjualanController::class);

    Route::get('/cetakDetail/{id}', [DetailPenjualanController::class, 'cetakDetail'])->name('cetakDetail');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});

