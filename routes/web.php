<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, CartController, SellerController, MarketplaceController, TransactionController};

Route::get('/', function () { return view('landing'); })->name('landing');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Profil Pengguna
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Pembeli
    Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/tambah', [CartController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/hapus/{id}', [CartController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan', [TransactionController::class, 'index'])->name('pesanan.index');

    // Penjual
    Route::prefix('seller')->group(function () {
        Route::get('/produk', [SellerController::class, 'kelolaProduk'])->name('seller.produk');
        Route::post('/tambah', [SellerController::class, 'tambahProduk'])->name('seller.produk.tambah');
        Route::delete('/hapus/{id}', [SellerController::class, 'hapusProduk'])->name('seller.produk.hapus');
        Route::get('/pesanan', [SellerController::class, 'pesananMasuk'])->name('seller.pesanan');
    });
});