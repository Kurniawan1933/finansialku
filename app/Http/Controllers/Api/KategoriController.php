<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    // ============================
    // GET : Semua Kategori
    // ============================
    public function index()
    {
        $kategori = Kategori::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kategori berhasil diambil',
            'data' => $kategori
        ]);
    }

    // ============================
    // POST : Tambah Kategori
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100'
        ]);

        $kategori = Kategori::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $kategori
        ], 201);
    }

    // ============================
    // PUT : Update Kategori
    // ============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:100'
        ]);

        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $kategori->update([
            'nama' => $request->nama
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diupdate',
            'data' => $kategori
        ]);
    }

    // ============================
    // DELETE : Hapus Kategori
    // ============================
    public function destroy($id)
    {
        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
