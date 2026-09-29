<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Authentication
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Controllers
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\LaporanBarangMasukController;
use App\Http\Controllers\LaporanBarangKeluarController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// ==========================================================
// HOME / HOMEPAGE
// ==========================================================

Route::get('/', [HomepageController::class, 'index']);

Route::get('/about', [HomepageController::class, 'about'])
    ->name('about');

Route::get('/contact', [HomepageController::class, 'contact'])
    ->name('contact');

Route::get('/menu', [HomepageController::class, 'menu'])
    ->name('menu');

Route::get('/kategori', [HomepageController::class, 'kategori'])
    ->name('kategori');


// ==========================================================
// HOME REDIRECT
// ==========================================================

Route::get('/home', function () {
    return redirect('/dashboard');
})->name('home');


// ==========================================================
// DASHBOARD
// ==========================================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');


// ==========================================================
// USER
// ==========================================================

Route::resource('/user', UserController::class);


// ==========================================================
// VENDOR
// ==========================================================

Route::resource('vendor', VendorController::class);


// ==========================================================
// KATEGORI
// ==========================================================

Route::resource('kategori', KategoriController::class);


// ==========================================================
// BARANG
// ==========================================================

Route::resource('barang', BarangController::class);


// ==========================================================
// BARANG MASUK
// ==========================================================

Route::get('barang-masuk', [BarangMasukController::class, 'index'])
    ->name('barang-masuk.index');

Route::post('barang-masuk', [BarangMasukController::class, 'store'])
    ->name('barang-masuk.store');

Route::post('barang-masuk/upload-bukti/{id}', [BarangMasukController::class, 'uploadBukti'])
    ->name('barangmasuk.uploadBukti');

Route::delete('barang-masuk/{id}', [BarangMasukController::class, 'destroy'])
    ->name('barangmasuk.destroy');


// ==========================================================
// BARANG KELUAR
// ==========================================================

Route::get('barang-keluar', [BarangKeluarController::class, 'index'])
    ->name('barang-keluar.index');

Route::post('barang-keluar', [BarangKeluarController::class, 'store'])
    ->name('barang-keluar.store');

Route::get('barang-keluar/{id}/nota', [BarangKeluarController::class, 'nota'])
    ->name('barangkeluar.nota');

Route::delete('barang-keluar/{id}', [BarangKeluarController::class, 'destroy'])
    ->name('barangkeluar.destroy');


// ==========================================================
// LAPORAN STOK
// ==========================================================

Route::get('/laporan-stok', [LaporanStokController::class, 'index'])
    ->name('laporan.stok');

Route::get('/laporan-stok/pdf', [LaporanStokController::class, 'exportPdf'])
    ->name('laporan.stok.pdf');

Route::get('/laporan-stok/csv', [LaporanStokController::class, 'exportCsv'])
    ->name('laporan.stok.csv');


// ==========================================================
// LAPORAN BARANG MASUK
// ==========================================================

Route::get('/laporan-barang-masuk', [LaporanBarangMasukController::class, 'index'])
    ->name('laporan.barang.masuk');

Route::get('/laporan-barang-masuk/pdf', [LaporanBarangMasukController::class, 'exportPdf'])
    ->name('laporan.masuk.pdf');

Route::get('/laporan-barang-masuk/csv', [LaporanBarangMasukController::class, 'exportCsv'])
    ->name('laporan.masuk.csv');


// ==========================================================
// LAPORAN BARANG KELUAR
// ==========================================================

Route::get('/laporan-barang-keluar', [LaporanBarangKeluarController::class, 'index'])
    ->name('laporan.barang.keluar');

Route::get('/laporan-barang-keluar/pdf', [LaporanBarangKeluarController::class, 'exportPdf'])
    ->name('laporan.keluar.pdf');

Route::get('/laporan-barang-keluar/csv', [LaporanBarangKeluarController::class, 'exportCsv'])
    ->name('laporan.keluar.csv');


// ==========================================================
// AUTHENTICATION
// ==========================================================

Auth::routes();