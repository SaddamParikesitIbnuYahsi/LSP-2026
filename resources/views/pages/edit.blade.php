@extends('layout.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom">
            <h3 class="fw-bold mb-4">Edit Cerita</h3>
            <form action="{{ route('articles.update', $article->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul</label>
                    <input type="text" name="title" class="form-control rounded-input" placeholder="Masukkan judul..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <input type="text" name="category" class="form-control rounded-input" placeholder="Misal: Teknologi" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Isi Cerita</label>
                    <textarea name="content" class="form-control rounded-input" rows="5" placeholder="Tuliskan pemikiran Anda..." required></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-main px-5">Simpan Publikasi</button>
                    <a href="/articles" class="btn btn-light rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection