<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h2>Tambah Produk</h2>

<form action="{{ route('produk.store') }}" method="POST">
    @csrf

    <p>
        Kode Produk <br>
        <input type="text" name="kode_produk">
    </p>

    <p>
        Nama Produk <br>
        <input type="text" name="nama_produk">
    </p>

    <p>
        Harga <br>
        <input type="number" name="harga">
    </p>

    <p>
        Stok <br>
        <input type="number" name="stok">
    </p>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
