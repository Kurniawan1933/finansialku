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
        $request->validate([
            'nama' => 'required|max:100'
        ]);

        Kategori::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
        ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
{
    $kategori = Kategori::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('kategori.edit', compact('kategori'));
}

//edit dan update data kategori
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
