<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // ==========================
        // AMBIL PARAMETER FILTER
        // ==========================
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        // ==========================
        // QUERY DASAR TRANSAKSI
        // ==========================
        $transaksiQuery = Transaksi::where('user_id', Auth::id());

        // ==========================
        // FILTER RENTANG TANGGAL
        // ==========================
        if ($tanggalAwal && $tanggalAkhir) {
            $transaksiQuery->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $transaksiQuery->where('tanggal', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $transaksiQuery->where('tanggal', '<=', $tanggalAkhir);
        }

        // ==========================
        // Total Pemasukan
        // ==========================
        $totalPemasukan = (clone $transaksiQuery)
            ->where('jenis', 'Pemasukan')
            ->sum('nominal');

        // ==========================
        // Total Pengeluaran
        // ==========================
        $totalPengeluaran = (clone $transaksiQuery)
            ->where('jenis', 'Pengeluaran')
            ->sum('nominal');

        // ==========================
        // Saldo
        // ==========================
        $saldo = $totalPemasukan - $totalPengeluaran;

        // ==========================
        // Statistik Dashboard
        // ==========================
        $totalTransaksi = (clone $transaksiQuery)->count();

        $totalKategori = Kategori::where('user_id', Auth::id())->count();

        // ==========================
        // Budget (bulan berjalan)
        // ==========================
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $totalBudget = Budget::where('user_id', Auth::id())
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->sum('nominal');

        // ==========================
        // Informasi Budget
        // ==========================
        $budgetTerpakai = $totalPengeluaran;
        $sisaBudget = $totalBudget - $budgetTerpakai;
        $statusBudget = $sisaBudget >= 0 ? 'Aman' : 'Over Budget';

        // ==========================
        // 5 Transaksi Terbaru (dengan filter)
        // ==========================
        $transaksiTerbaru = (clone $transaksiQuery)
            ->with('kategori')
            ->latest('tanggal')
            ->take(5)
            ->get();

        // ==========================
        // Progress Budget per Kategori
        // ==========================
        $budget = Budget::where('user_id', Auth::id())
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->with('kategori')
            ->get();

        foreach ($budget as $item) {
            $terpakai = Transaksi::where('user_id', Auth::id())
                ->where('jenis', 'Pengeluaran')
                ->where('kategori_id', $item->kategori_id);

            // Terapkan filter tanggal jika ada
            if ($tanggalAwal && $tanggalAkhir) {
                $terpakai->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
            } elseif ($tanggalAwal) {
                $terpakai->where('tanggal', '>=', $tanggalAwal);
            } elseif ($tanggalAkhir) {
                $terpakai->where('tanggal', '<=', $tanggalAkhir);
            } else {
                $terpakai->whereMonth('tanggal', $bulan)
                         ->whereYear('tanggal', $tahun);
            }

            $item->terpakai = $terpakai->sum('nominal');
            $item->persen = $item->nominal > 0
                ? min(($item->terpakai / $item->nominal) * 100, 100)
                : 0;
            $item->lebih = $item->terpakai > $item->nominal;
        }

        // ==================================================
        // GRAFIK BAR (Pemasukan vs Pengeluaran - bulan ini)
        // ==================================================
        $grafik = Transaksi::select(
                'jenis',
                DB::raw('SUM(nominal) as total')
            )
            ->where('user_id', Auth::id());

        // Terapkan filter tanggal
        if ($tanggalAwal && $tanggalAkhir) {
            $grafik->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $grafik->where('tanggal', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $grafik->where('tanggal', '<=', $tanggalAkhir);
        } else {
            $grafik->whereMonth('tanggal', $bulan)
                   ->whereYear('tanggal', $tahun);
        }

        $grafik = $grafik->groupBy('jenis')->get();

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

        // ==================================================
        // LINE CHART (12 BULAN)
        // ==================================================
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        for ($i = 1; $i <= 12; $i++) {
            $queryPemasukan = Transaksi::where('user_id', Auth::id())
                ->where('jenis', 'Pemasukan')
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $i);

            $queryPengeluaran = Transaksi::where('user_id', Auth::id())
                ->where('jenis', 'Pengeluaran')
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $i);

            // Terapkan filter tanggal jika ada (hanya jika filter aktif)
            if ($tanggalAwal && $tanggalAkhir) {
                $queryPemasukan->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
                $queryPengeluaran->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
            } elseif ($tanggalAwal) {
                $queryPemasukan->where('tanggal', '>=', $tanggalAwal);
                $queryPengeluaran->where('tanggal', '>=', $tanggalAwal);
            } elseif ($tanggalAkhir) {
                $queryPemasukan->where('tanggal', '<=', $tanggalAkhir);
                $queryPengeluaran->where('tanggal', '<=', $tanggalAkhir);
            }

            $chartPemasukan[] = $queryPemasukan->sum('nominal');
            $chartPengeluaran[] = $queryPengeluaran->sum('nominal');
        }

        // ==================================================
        // PIE CHART (Pengeluaran per Kategori)
        // ==================================================
        $pieQuery = Transaksi::select(
                'kategori_id',
                DB::raw('SUM(nominal) as total')
            )
            ->where('user_id', Auth::id())
            ->where('jenis', 'Pengeluaran');

        // Terapkan filter tanggal
        if ($tanggalAwal && $tanggalAkhir) {
            $pieQuery->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $pieQuery->where('tanggal', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $pieQuery->where('tanggal', '<=', $tanggalAkhir);
        } else {
            $pieQuery->whereMonth('tanggal', $bulan)
                     ->whereYear('tanggal', $tahun);
        }

        $pie = $pieQuery->groupBy('kategori_id')->get();

        $pieLabels = [];
        $pieData = [];

        foreach ($pie as $item) {
            $kategori = Kategori::find($item->kategori_id);
            if ($kategori) {
                $pieLabels[] = $kategori->nama;
                $pieData[] = $item->total;
            }
        }

        // ==================================================
        // Kategori Terboros
        // ==================================================
        $kategoriTerboros = Kategori::select(
                'kategoris.nama',
                DB::raw('SUM(transaksis.nominal) as total')
            )
            ->join('transaksis', 'kategoris.id', '=', 'transaksis.kategori_id')
            ->where('transaksis.user_id', Auth::id())
            ->where('transaksis.jenis', 'Pengeluaran');

        // Terapkan filter tanggal
        if ($tanggalAwal && $tanggalAkhir) {
            $kategoriTerboros->whereBetween('transaksis.tanggal', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $kategoriTerboros->where('transaksis.tanggal', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $kategoriTerboros->where('transaksis.tanggal', '<=', $tanggalAkhir);
        } else {
            $kategoriTerboros->whereMonth('transaksis.tanggal', $bulan)
                             ->whereYear('transaksis.tanggal', $tahun);
        }

        $kategoriTerboros = $kategoriTerboros
            ->groupBy('kategoris.id', 'kategoris.nama')
            ->orderByDesc('total')
            ->first();

        // ==================================================
        // Pengeluaran Terbesar
        // ==================================================
        $pengeluaranTerbesar = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'Pengeluaran');

        // Terapkan filter tanggal
        if ($tanggalAwal && $tanggalAkhir) {
            $pengeluaranTerbesar->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $pengeluaranTerbesar->where('tanggal', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $pengeluaranTerbesar->where('tanggal', '<=', $tanggalAkhir);
        } else {
            $pengeluaranTerbesar->whereMonth('tanggal', $bulan)
                                ->whereYear('tanggal', $tahun);
        }

        $pengeluaranTerbesar = $pengeluaranTerbesar
            ->with('kategori')
            ->orderByDesc('nominal')
            ->first();

        // ==========================
        // RETURN VIEW
        // ==========================
        return view('dashboard.index', compact(
            'user',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'totalTransaksi',
            'totalKategori',
            'totalBudget',
            'budgetTerpakai',
            'sisaBudget',
            'statusBudget',
            'transaksiTerbaru',
            'budget',
            'pemasukanGrafik',
            'pengeluaranGrafik',
            'chartLabels',
            'chartPemasukan',
            'chartPengeluaran',
            'pieLabels',
            'pieData',
            'kategoriTerboros',
            'pengeluaranTerbesar'
        ));
    }
}
