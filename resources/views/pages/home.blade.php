@extends('layout.app')
@section('content')
<div class="row align-items-center py-5 shadow-sm bg-white border-bottom" style="border-radius: 0 0 50px 50px; margin-top: -30px;">
    <div class="col-md-6 px-5">
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -2px;">Explore Your Perspective.</h1>
        <p class="text-muted fs-5 mb-5">
            Selamat datang di ruang kerja digital Anda. <br>
            Kelola ide, draf, dan publikasi artikel Anda dengan antarmuka yang bersih dan minimalis.
        </p>
        <div class="d-flex gap-3">
            <a href="/articles" class="btn btn-main btn-lg px-5 shadow-sm">Kelola Data</a>
            <a href="/articles/create" class="btn btn-outline-dark btn-lg rounded-pill px-4">Tulis Baru</a>
        </div>
    </div>
    <div class="col-md-6 text-end pe-5">
        <!-- Gambar Hero tetap dipertahankan agar tidak sepi -->
        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=600&auto=format&fit=crop" 
             class="img-fluid" style="border-radius: 50px;" alt="Hero">
    </div>
</div>

<!-- Section Fitur Singkat (Sebagai pengganti agar halaman tidak terlalu kosong) -->
<div class="container mt-5 pt-4 text-center">
    <div class="row g-4">
        <div class="col-md-4">
            <h6 class="fw-bold text-uppercase small text-muted">Akses Cepat</h6>
            <p class="small text-secondary">Akses instan ke semua data artikel dari dashboard utama.</p>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold text-uppercase small text-muted">Manajemen Data</h6>
            <p class="small text-secondary">Fitur CRUD lengkap untuk edit dan hapus artikel secara efisien.</p>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold text-uppercase small text-muted">Output Laporan</h6>
            <p class="small text-secondary">Cetak ringkasan data ke dalam format PDF secara otomatis.</p>
        </div>
    </div>
</div>
@endsection