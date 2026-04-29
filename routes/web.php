<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Home
Route::get('/', [ArticleController::class, 'home'])->name('home');

// 2. Kelola Artikel (Daftar CRUD)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// 3. Form Tambah Artikel
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');

// 4. Proses Simpan Artikel Baru
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

// 5. Halaman Baca Artikel (Detail)
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

// 6. Form Edit Artikel
Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

// 7. Proses Update Artikel
Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');

// 8. Proses Hapus Artikel
Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');

// 9. Halaman Kontak
Route::get('/contact', function() { 
    return view('pages.contact'); 
})->name('contact');

// 10. Fitur Cetak PDF
Route::get('/download-pdf', [ArticleController::class, 'downloadPDF'])->name('download.pdf');