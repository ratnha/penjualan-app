<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransaksiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Transaksi::select(
            'created_at',
            'qty',
            'total'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Qty',
            'Total'
        ];
    }
}
