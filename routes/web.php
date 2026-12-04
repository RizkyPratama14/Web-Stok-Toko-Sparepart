<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\KatalogController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\KategoriController;
use App\Http\Controllers\Backend\MerekMotorController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Backend\SparepartController;
use App\Http\Controllers\Backend\TransaksiController;
use App\Http\Controllers\Backend\StokController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ReportController;

/*
|--------------------------------------------------------------------------
| Frontend Routes (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/reload-captcha', [AuthController::class, 'reloadCaptcha']);

/*
|--------------------------------------------------------------------------
| Pelanggan Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pelanggan.dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Backend Routes (Admin & Staf)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,staf'])->prefix('backend')->name('backend.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('merek-motor', MerekMotorController::class)->except(['show']);
    Route::resource('supplier', SupplierController::class)->except(['show']);
    Route::resource('sparepart', SparepartController::class)->except(['show']);

    // Transaksi
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // Stok
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/log', [StokController::class, 'log'])->name('stok.log');
    Route::post('/stok/tambah', [StokController::class, 'tambahStok'])->name('stok.tambah');

    // Admin Only
    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);
        Route::get('/report/penjualan', [ReportController::class, 'penjualan'])->name('report.penjualan');
        Route::get('/report/penjualan/pdf', [ReportController::class, 'penjualanPdf'])->name('report.penjualan.pdf');
    });

    // Struk for Admin & Staf
    Route::get('/report/struk/{id}', [ReportController::class, 'strukPdf'])->name('report.struk');
});
