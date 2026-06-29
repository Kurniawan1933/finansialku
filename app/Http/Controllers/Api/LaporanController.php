<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::where('user_id', Auth::id())
            ->with('kategori');

        if ($request->filled('tanggal_awal')) {

            $query->whereDate(
                'tanggal',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {

            $query->whereDate(
                'tanggal',
                '<=',
                $request->tanggal_akhir
            );
        }

        $transaksi = $query
            ->orderByDesc('tanggal')
            ->get();

        $totalPemasukan = $transaksi
            ->where('jenis', 'Pemasukan')
            ->sum('nominal');

        $totalPengeluaran = $transaksi
            ->where('jenis', 'Pengeluaran')
            ->sum('nominal');

        return response()->json([

            'success' => true,

            'message' => 'Data laporan berhasil diambil',

            'data' => [

                'total_pemasukan' => $totalPemasukan,

                'total_pengeluaran' => $totalPengeluaran,

                'saldo' => $totalPemasukan - $totalPengeluaran,

                'transaksi' => $transaksi

            ]

        ]);
    }
}
