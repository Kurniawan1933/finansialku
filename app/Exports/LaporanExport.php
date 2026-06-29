<?php

namespace App\Exports;

use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Transaksi::where('user_id', Auth::id())
            ->with('kategori')
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {

                return [

                    'Tanggal'      => $item->tanggal,
                    'Jenis'        => $item->jenis,
                    'Kategori'     => $item->kategori->nama,
                    'Nominal'      => $item->nominal,
                    'Keterangan'   => $item->keterangan,

                ];

            });
    }

    public function headings(): array
    {
        return [

            'Tanggal',
            'Jenis',
            'Kategori',
            'Nominal',
            'Keterangan'

        ];
    }
}
