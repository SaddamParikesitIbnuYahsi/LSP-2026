<h2 style="text-align: center;">LAPORAN ARTIKEL</h2>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #ddd;">
            <th>No</th> <th>Judul</th> <th>Kategori</th> <th>Tanggal Buat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articles as $key => $a)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->category }}</td>
            <td>{{ $a->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
