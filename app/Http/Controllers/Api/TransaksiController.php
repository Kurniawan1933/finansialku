<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // ==================================
    // GET Semua Transaksi
    // ==================================

    public function index()
    {
        $transaksi = Transaksi::where('user_id', Auth::id())
            ->with('kategori')
            ->orderByDesc('tanggal')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data transaksi berhasil diambil',
            'data' => $transaksi
        ]);
    }

    // tambah transaksi
    public function store(Request $request)
{
    $request->validate([
        'kategori_id' => 'required|exists:kategoris,id',
        'jenis'       => 'required|in:Pemasukan,Pengeluaran',
        'tanggal'     => 'required|date',
        'nominal'     => 'required|numeric|min:1',
        'keterangan'  => 'nullable|string'
    ]);

    $transaksi = Transaksi::create([
        'user_id'     => Auth::id(),
        'kategori_id' => $request->kategori_id,
        'jenis'       => $request->jenis,
        'tanggal'     => $request->tanggal,
        'nominal'     => $request->nominal,
        'keterangan'  => $request->keterangan
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Transaksi berhasil ditambahkan',
        'data'    => $transaksi
    ], 201);
}

//edit transaksi
public function update(Request $request, $id)
{
    $request->validate([
        'kategori_id' => 'required|exists:kategoris,id',
        'jenis'       => 'required|in:Pemasukan,Pengeluaran',
        'tanggal'     => 'required|date',
        'nominal'     => 'required|numeric|min:1',
        'keterangan'  => 'nullable|string'
    ]);

    $transaksi = Transaksi::where('user_id', Auth::id())
        ->find($id);

    if (!$transaksi) {

        return response()->json([
            'success' => false,
            'message' => 'Transaksi tidak ditemukan'
        ], 404);

    }

    $transaksi->update([
        'kategori_id' => $request->kategori_id,
        'jenis'       => $request->jenis,
        'tanggal'     => $request->tanggal,
        'nominal'     => $request->nominal,
        'keterangan'  => $request->keterangan
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Transaksi berhasil diupdate',
        'data'    => $transaksi
    ]);
}

//hapus transaksi
public function destroy($id)
{
    $transaksi = Transaksi::where('user_id', Auth::id())
        ->find($id);

    if (!$transaksi) {

        return response()->json([
            'success' => false,
            'message' => 'Transaksi tidak ditemukan'
        ], 404);

    }

    $transaksi->delete();

    return response()->json([
        'success' => true,
        'message' => 'Transaksi berhasil dihapus'
    ]);
}

}
