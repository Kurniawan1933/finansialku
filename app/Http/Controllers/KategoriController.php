<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        return view('kategori.index', compact('kategori'));
    }

    public function tambah()
    {
        return view('kategori.tambah');
    }

    public function simpan(Request $request)
{
    $entries = json_decode($request->entries, true);

    if (empty($entries)) {
        return redirect('/kategori')
            ->with('error', 'Belum ada kategori yang akan disimpan.');
    }

    $berhasil = 0;
    $gagal = [];

    foreach ($entries as $entry) {

        // Validasi
        if (empty($entry['nama'])) {
            $gagal[] = 'Nama kategori tidak boleh kosong.';
            continue;
        }

        // Cek apakah kategori sudah ada
        $cek = Kategori::where('user_id', Auth::id())
            ->where('nama', trim($entry['nama']))
            ->exists();

        if ($cek) {
            $gagal[] = '"' . $entry['nama'] . '" sudah ada.';
            continue;
        }

        // Simpan
        Kategori::create([
            'user_id' => Auth::id(),
            'nama' => trim($entry['nama']),
        ]);

        $berhasil++;
    }

    if ($berhasil > 0) {

        if (count($gagal) > 0) {

            return redirect('/kategori')
                ->with('success', $berhasil . ' kategori berhasil ditambahkan.')
                ->with('error', implode('<br>', $gagal));

        }

        return redirect('/kategori')
            ->with('success', $berhasil . ' kategori berhasil ditambahkan.');
    }

    return redirect('/kategori')
        ->with('error', 'Tidak ada kategori yang berhasil disimpan.');
}


    public function edit($id)
    {
        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:100',
        ]);

        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori->update([
            'nama' => $request->nama,
        ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function hapus($id)
    {
        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori->delete();

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
