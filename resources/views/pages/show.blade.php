@extends('layout.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <!-- Tombol Kembali -->
        <a href="/articles" class="btn btn-light rounded-pill mb-4 px-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="card-custom">
            <!-- Header Artikel -->
            <div class="mb-4 text-center">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-3 border">{{ $article->category }}</span>
                <h1 class="fw-bold display-5 mb-3">{{ $article->title }}</h1>
                <p class="text-muted small">Dipublikasikan pada {{ $article->created_at->format('d M Y') }}</p>
            </div>

            <!-- Konten Artikel -->
            <div class="article-body fs-5 lh-lg text-secondary p-md-4">
                {!! nl2br(e($article->content)) !!}
            </div>

            <!-- Footer Artikel (Share ke WA) -->
            <div class="mt-5 pt-4 border-top text-center">
                <p class="small fw-bold text-muted mb-3">BAGIKAN PERSPEKTIF INI</p>
                <a href="https://api.whatsapp.com/send?text=Baca artikel menarik ini: {{ url()->current() }}" 
                   target="_blank" class="btn btn-success rounded-pill px-4">
                   Bagikan ke WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection