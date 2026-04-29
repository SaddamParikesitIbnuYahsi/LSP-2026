@extends('layout.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Artikel</h2>
    <div>
        <a href="{{ route('download.pdf') }}" class="btn btn-outline-dark rounded-pill me-2">Ekspor PDF</a>
        <a href="{{ route('articles.create') }}" class="btn btn-main">Tulis Artikel Baru</a>
    </div>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover border-0">
            <thead>
                <tr class="text-muted small">
                    <th class="border-0">JUDUL ARTIKEL</th>
                    <th class="border-0">KATEGORI</th>
                    <th class="border-0 text-end">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $a)
<tr class="align-middle">
    <td class="border-0 fw-bold py-3 text-dark">{{ $a->title }}</td>
    <td class="border-0"><span class="badge bg-light text-dark rounded-pill px-3">{{ $a->category }}</span></td>
    <td class="border-0 text-end">
        <!-- Tombol Lihat -->
        <a href="{{ route('articles.show', $a->id) }}" class="btn btn-sm btn-dark rounded-pill">Lihat</a>
        
        <a href="{{ route('articles.edit', $a->id) }}" class="btn btn-sm btn-outline-dark rounded-pill">Edit</a>
        
        <form action="{{ route('articles.destroy', $a->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Hapus?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection