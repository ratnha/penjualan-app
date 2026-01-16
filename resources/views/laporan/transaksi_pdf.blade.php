<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; font-size:12px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">LAPORAN TRANSAKSI</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>User</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>
   <tbody>
@foreach($transaksi as $t)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $t->created_at->format('d-m-Y') }}</td>
    <td>{{ optional($t->produk)->nama_produk ?? '-' }}</td>
    <td>{{ optional($t->user)->name ?? '-' }}</td>
    <td>{{ $t->qty }}</td>
    <td>Rp {{ number_format($t->total,0,',','.') }}</td>
</tr>
@endforeach
</tbody>

</table>

</body>
</html>
