<?php

namespace App\Http\Controllers;


use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use App\Models\Kategori;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
{
    $query = Transaksi::where('user_id', Auth::id())
        ->with('kategori');

    // Filter Tanggal Awal
    if ($request->tanggal_awal) {
        $query->whereDate('tanggal', '>=', $request->tanggal_awal);
    }

    // Filter Tanggal Akhir
    if ($request->tanggal_akhir) {
        $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
    }

    // Filter Jenis
    if ($request->jenis) {
        $query->where('jenis', $request->jenis);
    }

    // Filter Kategori
    if ($request->kategori_id) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Cari Keterangan
    if ($request->cari) {
        $query->where('keterangan', 'like', '%' . $request->cari . '%');
    }

    $transaksi = $query
        ->orderBy('tanggal', 'desc')
        ->get();

    $kategori = Kategori::where('user_id', Auth::id())
        ->orderBy('nama')
        ->get();

    return view('transaksi.index', compact(
        'transaksi',
        'kategori'
    ));
}

    public function tambah()
    {
        $kategori = Kategori::where('user_id', Auth::id())
        ->orderBy('nama')
        ->get();

    return view('transaksi.tambah', compact('kategori'));
    }

public function simpan(Request $request)
{
    $entries = json_decode($request->entries, true);

    if (empty($entries)) {
        return back()->with('error', 'Belum ada transaksi yang akan disimpan.');
    }

    foreach ($entries as $entry) {

        Transaksi::create([
            'user_id'      => Auth::id(),
            'kategori_id'  => $entry['kategori_id'],
            'jenis'        => $entry['jenis'],
            'tanggal'      => $entry['tanggal'],
            'nominal'      => $entry['nominal'],
            'keterangan'   => $entry['keterangan'] ?? null,
        ]);

    }

    return redirect()->route('transaksi.index')
        ->with('success', 'Semua transaksi berhasil disimpan.');
}

//edit transaksi
public function edit($id)
{
    $transaksi = Transaksi::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $kategori = Kategori::where('user_id', Auth::id())
        ->orderBy('nama')
        ->get();

    return view('transaksi.edit', compact('transaksi', 'kategori'));
}

//update edit transaksi
public function update(Request $request, $id)
{
    $request->validate([
        'jenis' => 'required',
        'kategori_id' => 'required',
        'tanggal' => 'required|date',
        'nominal' => 'required|numeric|min:1',
        'keterangan' => 'nullable'
    ]);

    $transaksi = Transaksi::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $transaksi->update([
        'jenis'        => $request->jenis,
        'kategori_id'  => $request->kategori_id,
        'tanggal'      => $request->tanggal,
        'nominal'      => $request->nominal,
        'keterangan'   => $request->keterangan,
    ]);

    return redirect('/transaksi')
        ->with('success', 'Transaksi berhasil diubah.');
}

//hapus transaksi
public function hapus($id)
{
    $transaksi = Transaksi::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $transaksi->delete();

    return redirect('/transaksi')
        ->with('success', 'Transaksi berhasil dihapus.');
}


}
