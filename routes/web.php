<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = Auth::user();
    if (! $user) {
        return redirect()->route('login');
    }

    return ($user instanceof User && $user->isAdmin())
        ? redirect()->route('products.index')
        : redirect()->route('kasir.index');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kasir & Laporan (digunakan Siswa Kasir & Admin)
    Route::get('/kasir', [PosController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/cart/add', [PosController::class, 'addToCart'])->name('kasir.cart.add');
    Route::post('/kasir/cart/update', [PosController::class, 'updateCart'])->name('kasir.cart.update');
    Route::post('/kasir/cart/clear', [PosController::class, 'clearCart'])->name('kasir.cart.clear');

    Route::get('/kasir/pembayaran', [PosController::class, 'checkout'])->name('kasir.checkout');
    Route::post('/kasir/pembayaran', [PosController::class, 'processPayment'])->name('kasir.pay');
    Route::get('/kasir/transaksi/{transaction}/berhasil', [PosController::class, 'success'])->name('kasir.success');
    Route::get('/kasir/transaksi/{transaction}/struk', [PosController::class, 'receipt'])->name('kasir.receipt');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');

    // Stok Barang (dapat dipantau Siswa, dikelola penuh oleh Admin)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Profil Siswa / Pengguna (ubah nama & ganti password sendiri)
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    // Khusus Admin: Kelola Produk (Tambah, Restok, Edit, Hapus) & Pengaturan Toko
    Route::middleware('admin')->group(function (): void {
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::post('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
        Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');
    });
});
