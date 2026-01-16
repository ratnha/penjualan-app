<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
</head>
<body>

<h2>Data Trnsaksi</h2>

<a href="{{ route('kategori.create') }}">Tambah transaksi</a>
<a href="{{ route('laporan.transaksi.pdf') }}" class="btn btn-danger">PDF</a>
<a href="{{ route('laporan.transaksi.excel') }}" class="btn btn-success">Excel</a>
<a href="{{ route('laporan.transaksi.chart') }}" class="btn btn-info">Chart</a>
