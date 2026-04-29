<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Class ArticleController
 * Menangani logika CRUD untuk manajemen artikel
 */
class ArticleController extends Controller 
{
    // Menampilkan halaman utama/landing page
    public function home() {
        return view('pages.home');
    }

    // Mengambil semua data artikel dari database untuk ditampilkan di index
    public function index() {
        $articles = Article::all();
        return view('pages.index', compact('articles'));
    }

    // Menampilkan form untuk membuat artikel baru
    public function create() {
        return view('pages.create');
    }

    // Menyimpan data artikel baru ke database dengan validasi
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'content' => 'required',
        ]);

        Article::create($request->all());
        return redirect()->route('articles.index');
    }

    // Menampilkan detail satu artikel berdasarkan ID
    public function show($id) {
        $article = Article::findOrFail($id);
        return view('pages.show', compact('article'));
    }

    // Menampilkan form edit untuk artikel tertentu
    public function edit($id) {
        $article = Article::findOrFail($id);
        return view('pages.edit', compact('article'));
    }

    // Memperbarui data artikel di database
    public function update(Request $request, $id) {
        Article::findOrFail($id)->update($request->all());
        return redirect()->route('articles.index');
    }

    // Menghapus data artikel dari database
    public function destroy($id) {
        Article::findOrFail($id)->delete();
        return redirect()->back();
    }

    // Menghasilkan dokumen PDF dari daftar artikel menggunakan library DomPDF
    public function downloadPDF() {
        $articles = Article::all();
        $pdf = Pdf::loadView('pages.pdf', compact('articles'));
        return $pdf->download('laporan-artikel.pdf');
    }
}