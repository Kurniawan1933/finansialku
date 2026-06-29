<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $totalPemasukan = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'Pemasukan')
            ->sum('nominal');

        $totalPengeluaran = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'Pengeluaran')
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $totalTransaksi = Transaksi::where('user_id', Auth::id())
            ->count();

        $totalKategori = Kategori::where('user_id', Auth::id())
            ->count();

        $totalBudget = Budget::where('user_id', Auth::id())
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->sum('nominal');

        $budgetTerpakai = $totalPengeluaran;

        $sisaBudget = $totalBudget - $budgetTerpakai;

        $statusBudget = $sisaBudget >= 0
            ? 'Aman'
            : 'Over Budget';

        return response()->json([
            'success' => true,
            'message' => 'Dashboard berhasil diambil',

            'data' => [

                'saldo' => $saldo,

                'total_pemasukan' => $totalPemasukan,

                'total_pengeluaran' => $totalPengeluaran,

                'total_transaksi' => $totalTransaksi,

                'total_kategori' => $totalKategori,

                'total_budget' => $totalBudget,

                'budget_terpakai' => $budgetTerpakai,

                'sisa_budget' => $sisaBudget,

                'status_budget' => $statusBudget

            ]

        ]);
    }

    public function chart()
{
    $tahun = Carbon::now()->year;
    $bulan = Carbon::now()->month;

    /*
    |--------------------------------------------------------------------------
    | BAR CHART (Bulan Ini)
    |--------------------------------------------------------------------------
    */

    $grafik = Transaksi::select(
            'jenis',
            DB::raw('SUM(nominal) as total')
        )
        ->where('user_id', Auth::id())
        ->whereYear('tanggal', $tahun)
        ->whereMonth('tanggal', $bulan)
        ->groupBy('jenis')
        ->get();

    $pemasukanGrafik = 0;
    $pengeluaranGrafik = 0;

    foreach ($grafik as $item) {

        if ($item->jenis == 'Pemasukan') {
            $pemasukanGrafik = $item->total;
        }

        if ($item->jenis == 'Pengeluaran') {
            $pengeluaranGrafik = $item->total;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LINE CHART (12 Bulan)
    |--------------------------------------------------------------------------
    */

    $labels = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    $chartPemasukan = [];
    $chartPengeluaran = [];

    for ($i = 1; $i <= 12; $i++) {

        $chartPemasukan[] = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'Pemasukan')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $i)
            ->sum('nominal');

        $chartPengeluaran[] = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'Pengeluaran')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $i)
            ->sum('nominal');
    }

    /*
    |--------------------------------------------------------------------------
    | PIE CHART (Pengeluaran per Kategori)
    |--------------------------------------------------------------------------
    */

    $pie = Transaksi::select(
            'kategori_id',
            DB::raw('SUM(nominal) as total')
        )
        ->with('kategori')
        ->where('user_id', Auth::id())
        ->where('jenis', 'Pengeluaran')
        ->groupBy('kategori_id')
        ->get();

    $pieLabels = [];
    $pieData = [];

    foreach ($pie as $item) {

        $pieLabels[] = $item->kategori->nama;

        $pieData[] = $item->total;
        /*
|--------------------------------------------------------------------------
| KATEGORI TERBOROS
|--------------------------------------------------------------------------
*/

$kategoriTerboros = Kategori::select(
        'kategoris.id',
        'kategoris.nama',
        DB::raw('SUM(transaksis.nominal) as total')
    )
    ->join('transaksis', 'kategoris.id', '=', 'transaksis.kategori_id')
    ->where('transaksis.user_id', Auth::id())
    ->where('transaksis.jenis', 'Pengeluaran')
    ->groupBy('kategoris.id', 'kategoris.nama')
    ->orderByDesc('total')
    ->first();

/*
|--------------------------------------------------------------------------
| PENGELUARAN TERBESAR
|--------------------------------------------------------------------------
*/

$pengeluaranTerbesar = Transaksi::where('user_id', Auth::id())
    ->where('jenis', 'Pengeluaran')
    ->with('kategori')
    ->orderByDesc('nominal')
    ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSE JSON
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'success' => true,

        'message' => 'Data chart berhasil diambil',

        'data' => [

            'bar_chart' => [

                'labels' => [
                    'Pemasukan',
                    'Pengeluaran'
                ],

                'data' => [
                    $pemasukanGrafik,
                    $pengeluaranGrafik
                ]

            ],

            'line_chart' => [

                'labels' => $labels,

                'pemasukan' => $chartPemasukan,

                'pengeluaran' => $chartPengeluaran

            ],

            'pie_chart' => [

            'labels' => $pieLabels,

            'data' => $pieData
        ],

        'kategori_terboros' => $kategoriTerboros,

        'pengeluaran_terbesar' => $pengeluaranTerbesar

        ]


    ]);

}



}
