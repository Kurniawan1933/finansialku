<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
class ExportController extends Controller
{
    public function pdf()
    {
        $transaksi = Transaksi::where('user_id', Auth::id())
            ->with('kategori')
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPemasukan = $transaksi
            ->where('jenis', 'Pemasukan')
            ->sum('nominal');

        $totalPengeluaran = $transaksi
            ->where('jenis', 'Pengeluaran')
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('export.pdf', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('laporan-keuangan.pdf');
    }

        public function excel()
        {
            return Excel::download(
                new LaporanExport,
                'laporan-keuangan.xlsx'
            );
        }
}
