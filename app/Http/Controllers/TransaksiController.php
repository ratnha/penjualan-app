<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function create()
    {
        $produks = Produk::all();
        return view('transaksi.create', compact('produks'));
    }


    public function index()
{
    $transaksis = Transaksi::latest()->get();
    return view('transaksi.index', compact('transaksis'));
}


    public function store(Request $request)
    {
        $produk = Produk::findOrFail($request->produk_id);
        $total = $produk->harga * $request->qty;

        Transaksi::create([
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'total' => $total
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil');
    }

   public function laporanPdf()
{
    $transaksi = Transaksi::with('produk','user')->get();

    $pdf = Pdf::loadView('laporan.transaksi_pdf', compact('transaksi'));
    return $pdf->download('laporan-transaksi.pdf');
}

// ================= EXCEL =================
public function laporanExcel()
{
    return Excel::download(
        new TransaksiExport,
        'laporan-transaksi.xlsx'
    );
}

// ================= CHART =================
public function chartTransaksi()
{
    $data = Transaksi::select(
        DB::raw('MONTH(created_at) as bulan'),
        DB::raw('SUM(total) as total')
    )
    ->groupBy('bulan')
    ->orderBy('bulan')
    ->get();

    return view('laporan.chart', compact('data'));
}
}
