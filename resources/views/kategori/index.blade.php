<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
</head>
<body>

<h2>Data Kategori</h2>

<a href="{{ route('kategori.create') }}">Tambah Kategori</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
    </tr>
    @foreach($kategoris as $kategori)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $kategori->nama_kategori }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
