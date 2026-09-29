<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    public function index()
    {
        $barang   = Barang::with('kategori')->get();
        $kategori = Kategori::all();

        return view('admin.barang.barang', compact('barang','kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'required',
            'kategori_id'   => 'required',
            'satuan'        => 'required',
            'stok'          => 'required|numeric',
            'stok_minimal'  => 'required|numeric|min:0',
            'harga'         => 'required|numeric',
        ]);

        Barang::create([
            'nama_barang'   => $request->nama_barang,
            'kategori_id'   => $request->kategori_id,
            'satuan'        => $request->satuan,
            'stok'          => $request->stok,
            'stok_minimal'  => $request->stok_minimal,
            'harga'         => $request->harga,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang'   => 'required',
            'kategori_id'   => 'required',
            'satuan'        => 'required',
            'stok'          => 'required|numeric',
            'stok_minimal'  => 'required|numeric|min:0',
            'harga'         => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang'   => $request->nama_barang,
            'kategori_id'   => $request->kategori_id,
            'satuan'        => $request->satuan,
            'stok'          => $request->stok,
            'stok_minimal'  => $request->stok_minimal,
            'harga'         => $request->harga,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        Barang::destroy($id);

        return redirect()->back()->with('success', 'Barang berhasil dihapus');
    }
    
}
