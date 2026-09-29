<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        $totalKategori = $kategori->count();

        return view('admin.kategori.kategori', compact(
            'kategori',
            'totalKategori'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        Kategori::findOrFail($id)->update($request->all());
        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kategori::destroy($id);
        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
