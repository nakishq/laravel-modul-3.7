<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CategoryController;

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman About
Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Nakisha Selfina',
        'kelas' => 'D4SM-48-05',
        'nim'   => '707082400097',
    ]);
});

// Halaman Contact
Route::get('/contact', function () {
    return view('pages.contact');
});

// Halaman Sapa
Route::get('/sapa', [SapaController::class, 'index']);

// Halaman Mahasiswa (Latihan Mandiri)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// --- ROUTE PRODUCT (MODUL 8 & 9) ---
// Menampilkan data produk dari database
Route::get('/product', [ProductController::class, 'index']);

// Menampilkan halaman form tambah produk
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// Memasukkan data dari form ke dalam database (Modul 9)
Route::post('/product', [ProductController::class, 'store']);

// Menampilkan detail 1 produk berdasarkan id
Route::get('/product/{id}', [ProductController::class, 'show']);

// Menampilkan halaman form edit produk
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// Menyimpan perubahan data produk yang di-edit
Route::put('/product/{id}', [ProductController::class, 'update']);

// Menghapus data produk
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Route otomatis untuk halaman Kategori Produk
Route::resource('/category', CategoryController::class);