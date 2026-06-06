<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminProdukController;
use App\Http\Controllers\Admin\AdminTransaksiController;

Route::get('/', [ProdukController::class, 'index'])->name('home');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::get('/checkout', [TransaksiController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [TransaksiController::class, 'checkout'])->name('checkout.proses');
    Route::get('/checkout/sukses/{id}', [TransaksiController::class, 'sukses'])->name('checkout.sukses');
    Route::get('/profil', [CustomerController::class, 'profil'])->name('customer.profil');
    Route::post('/profil', [CustomerController::class, 'updateProfil'])->name('customer.profil.update');
    Route::get('/riwayat', [CustomerController::class, 'riwayat'])->name('customer.riwayat');
});

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('produk', AdminProdukController::class)->names('admin.produk');
    Route::get('transaksi', [AdminTransaksiController::class, 'index'])->name('admin.transaksi');
    Route::get('transaksi/{id}', [AdminTransaksiController::class, 'show'])->name('admin.transaksi.show');
});

Route::prefix('admin')->middleware('auth')->group(function () { Route::resource('brand', \App\Http\Controllers\Admin\AdminBrandController::class)->names('admin.brand'); });
