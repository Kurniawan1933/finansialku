<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::where('user_id', Auth::id());

        if ($request->tanggal) {

            $query->whereDate('tanggal', $request->tanggal);

        }

        if ($request->bulan) {

            $query->whereMonth('tanggal', $request->bulan);

        }

        if ($request->tahun) {

            $query->whereYear('tanggal', $request->tahun);

        }

        $transaksi = $query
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

        return view('laporan.index', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }
}
