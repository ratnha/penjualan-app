<h3>Transaksi Penjualan</h3>

<form action="/transaksi" method="POST">
    @csrf

    <select name="produk_id">
        @foreach($produks as $p)
            <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
        @endforeach
    </select>

    <input type="number" name="qty" placeholder="Jumlah">

    <button type="submit">Simpan</button>
</form>
