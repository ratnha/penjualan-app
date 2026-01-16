<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form action="{{ route('produk.update', $produk->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Kode Produk <br>
        <input type="text" name="kode_produk" value="{{ $produk->kode_produk }}">
    </p>

    <p>
        Nama Produk <br>
        <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}">
    </p>

    <p>
        Harga <br>
        <input type="number" name="harga" value="{{ $produk->harga }}">
    </p>

    <p>
        Stok <br>
        <input type="number" name="stok" value="{{ $produk->stok }}">
    </p>

    <button type="submit">Update</button>
</form>

</body>
</html>
