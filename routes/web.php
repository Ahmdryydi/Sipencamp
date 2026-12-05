<?php

use App\Http\Controllers\CAiChat;
use App\Http\Controllers\Cauth;
use App\Http\Controllers\Cdashboard;
use App\Http\Controllers\Ckatalog;
use App\Http\Controllers\Ckategori;
use App\Http\Controllers\CKeranjang;
use App\Http\Controllers\Claporan;
use App\Http\Controllers\Cpaket;
use App\Http\Controllers\Cpembayaran;
use App\Http\Controllers\Cpenyewaan;
use App\Http\Controllers\Cperalatan;
use App\Http\Controllers\Culasan;
use App\Http\Controllers\Cuser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. MODUL AUTENTIKASI (LOGIN / REGISTER / LOGOUT)
// ==========================================
Route::get('/login', [Cauth::class, 'index'])->name('login');
Route::post('/login', [Cauth::class, 'authenticate'])->name('login.proses');
Route::get('/register', [Cauth::class, 'showRegister'])->name('register');
Route::post('/register', [Cauth::class, 'register'])->name('register.proses');
Route::post('/logout', [Cauth::class, 'logout'])->name('logout');

// ==========================================
// 2. MODUL PELANGGAN / USER (FRONTEND)
// ==========================================
Route::get('/', [Ckatalog::class, 'index'])->name('katalog.index');

// Halaman Katalog Lengkap (Filter Kategori Checkbox & Durasi)
Route::get('/katalog', [Ckatalog::class, 'products'])->name('katalog.products');

// Halaman Artikel Panduan & Cara Sewa
Route::get('/panduan/{slug?}', function ($slug = 'cara-sewa') {
    return view('user.panduan.show', ['slug' => $slug]);
})->name('panduan.show');

// Detail Alat & Paket
Route::get('/katalog/alat/{id}', [Ckatalog::class, 'detailAlat'])->name('katalog.detail_alat');
Route::get('/katalog/paket/{id}', [Ckatalog::class, 'detailPaket'])->name('katalog.detail_paket');

// Keranjang & AI Planner (Bisa diakses tanpa login)
Route::post('/keranjang/add', [CKeranjang::class, 'add'])->name('cart.add');
Route::post('/keranjang/update', [CKeranjang::class, 'update'])->name('cart.update');
Route::get('/keranjang', [CKeranjang::class, 'index'])->name('cart.index');
Route::post('/keranjang/remove', [CKeranjang::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/set-jadwal', [CKeranjang::class, 'setJadwal'])->name('cart.set_jadwal');
Route::post('/chat-ai', [CAiChat::class, 'chat'])->name('chat.ai');

// Checkout & Pembayaran (Khusus Pelanggan - guard web)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/checkout', [CKeranjang::class, 'checkout'])->name('checkout');
    Route::post('/checkout/proses', [CKeranjang::class, 'prosesCheckout'])->name('checkout.proses');

    Route::get('/pesanan', [CKeranjang::class, 'riwayatPesanan'])->name('pesanan.index');
    Route::get('/pesanan/{kode}', [CKeranjang::class, 'showPesanan'])->name('pesanan.show');
    Route::get('/pesanan/{kode}/status', [CKeranjang::class, 'cekStatusPesanan'])->name('pesanan.status');
    Route::post('/pesanan/{kode}/rating', [CKeranjang::class, 'simpanRating'])->name('pesanan.rating');
});

// Modul Administrator (Khusus Admin - guard admin)
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', [Cdashboard::class, 'index'])->name('dashboard');
    Route::resource('kategori', Ckategori::class);
    Route::resource('peralatan', Cperalatan::class);
    Route::resource('paket', Cpaket::class);
    Route::resource('user', Cuser::class);

    Route::get('/penyewaan', [Cpenyewaan::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/{id}', [Cpenyewaan::class, 'show'])->name('penyewaan.show');
    Route::patch('/penyewaan/{id}/status', [Cpenyewaan::class, 'updateStatus'])->name('penyewaan.status');
    Route::patch('/penyewaan/{id}/status', [Cpenyewaan::class, 'updateStatus'])->name('penyewaan.status');
    Route::patch('/penyewaan/{id}/update-status', [Cpenyewaan::class, 'updateStatus'])->name('penyewaan.updateStatus');

    Route::get('/pembayaran', [Cpembayaran::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{id}/verifikasi', [Cpembayaran::class, 'verifikasi'])->name('pembayaran.verifikasi');

    Route::get('/ulasan', [Culasan::class, 'index'])->name('ulasan.index');
    Route::delete('/ulasan/{id}', [Culasan::class, 'destroy'])->name('ulasan.destroy');

    Route::get('/laporan', [Claporan::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-excel', [Claporan::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/export-pdf', [Claporan::class, 'exportPdf'])->name('laporan.pdf');
});