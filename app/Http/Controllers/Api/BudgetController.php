<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{

    //tampilin budget
    public function index()
    {
        $budget = Budget::where('user_id', Auth::id())
            ->with('kategori')
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data budget berhasil diambil',
            'data' => $budget
        ]);
    }

    //tambah budget
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'bulan'       => 'required|integer|min:1|max:12',
            'tahun'       => 'required|integer',
            'nominal'     => 'required|numeric|min:1'
        ]);

        $budget = Budget::create([
            'user_id'     => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'bulan'       => $request->bulan,
            'tahun'       => $request->tahun,
            'nominal'     => $request->nominal
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Budget berhasil ditambahkan',
            'data'    => $budget
        ], 201);
    }

    //edit budget
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'bulan'       => 'required|integer|min:1|max:12',
            'tahun'       => 'required|integer',
            'nominal'     => 'required|numeric|min:1'
        ]);

        $budget = Budget::where('user_id', Auth::id())
            ->find($id);

        if (!$budget) {

            return response()->json([
                'success' => false,
                'message' => 'Budget tidak ditemukan'
            ], 404);

        }

        $budget->update([
            'kategori_id' => $request->kategori_id,
            'bulan'       => $request->bulan,
            'tahun'       => $request->tahun,
            'nominal'     => $request->nominal
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Budget berhasil diupdate',
            'data'    => $budget
        ]);
    }

    //delete budget
    public function destroy($id)
    {
        $budget = Budget::where('user_id', Auth::id())
            ->find($id);

        if (!$budget) {

            return response()->json([
                'success' => false,
                'message' => 'Budget tidak ditemukan'
            ], 404);

        }

        $budget->delete();

        return response()->json([
            'success' => true,
            'message' => 'Budget berhasil dihapus'
        ]);
    }
}
