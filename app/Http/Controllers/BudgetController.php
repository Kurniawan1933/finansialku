<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $budget = Budget::where('user_id', Auth::id())
            ->with('kategori')
            ->get();

        return view('budget.index', compact('budget'));
    }

    public function tambah()
    {
        $kategori = Kategori::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        return view('budget.tambah', compact('kategori'));
    }

    public function simpan(Request $request)
{
    $request->validate([
        'kategori_id' => 'required',
        'bulan' => 'required',
        'tahun' => 'required',
        'nominal' => 'required|numeric|min:1',
    ]);

    Budget::create([

        'user_id' => Auth::id(),

        'kategori_id' => $request->kategori_id,

        'bulan' => $request->bulan,

        'tahun' => $request->tahun,

        'nominal' => $request->nominal,

    ]);

    return redirect('/budget')
        ->with('success','Budget berhasil ditambahkan.');
}

    public function edit($id)
    {
        $budget = Budget::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori = Kategori::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        return view('budget.edit', compact('budget', 'kategori'));
    }

    public function update(Request $request,$id)
{
    $request->validate([
        'kategori_id'=>'required',
        'bulan'=>'required',
        'tahun'=>'required',
        'nominal'=>'required|numeric|min:1',
    ]);

    $budget = Budget::where('id',$id)
        ->where('user_id',Auth::id())
        ->firstOrFail();

    $budget->update([

        'kategori_id'=>$request->kategori_id,

        'bulan'=>$request->bulan,

        'tahun'=>$request->tahun,

        'nominal'=>$request->nominal,

    ]);

    return redirect('/budget')
        ->with('success','Budget berhasil diubah.');
}

    public function hapus($id)
    {
        $budget = Budget::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $budget->delete();

        return redirect('/budget')->with('success', 'Budget berhasil dihapus.');
    }
}
