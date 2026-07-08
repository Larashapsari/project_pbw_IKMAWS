<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PegawaiController as AdminPegawaiController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Models\Produk;

Route::get('/', function () {
    $produk = Produk::with('kategori')->orderBy('created_at', 'desc')->take(6)->get();
    return view('home', compact('produk'));
});

Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/{id}', [ProdukController::class, 'show']);

// Halaman galeri foto — pure visual, tanpa produk dari DB
Route::view('/galeri', 'galeri');

/*
|--------------------------------------------------------------------------
| Panel Admin (Owner & Pegawai)
|--------------------------------------------------------------------------
| - Owner   : akses penuh ke semua fitur (produk, kategori, kelola pegawai).
| - Pegawai : hanya bisa mengelola produk (tambah, edit, hapus produk katalog).
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Halaman login (hanya untuk yang belum login)
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Wajib login (owner ATAU pegawai) untuk semua route di bawah ini
    Route::middleware('admin.auth')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Produk: owner & pegawai sama-sama bisa tambah, edit, dan hapus
        Route::get('produk', [AdminProdukController::class, 'index'])->name('produk.index');
        Route::get('produk/create', [AdminProdukController::class, 'create'])->name('produk.create');
        Route::post('produk', [AdminProdukController::class, 'store'])->name('produk.store');
        Route::get('produk/{id}/edit', [AdminProdukController::class, 'edit'])->name('produk.edit');
        Route::put('produk/{id}', [AdminProdukController::class, 'update'])->name('produk.update');
        Route::delete('produk/{id}', [AdminProdukController::class, 'destroy'])->name('produk.destroy');

        // Khusus Owner: kelola kategori & kelola akun pegawai
        Route::middleware('admin.owner')->group(function () {
            Route::resource('kategori', AdminKategoriController::class)
                ->parameters(['kategori' => 'id'])
                ->except(['show']);

            Route::resource('pegawai', AdminPegawaiController::class)
                ->parameters(['pegawai' => 'id'])
                ->except(['show']);
        });
    });
});