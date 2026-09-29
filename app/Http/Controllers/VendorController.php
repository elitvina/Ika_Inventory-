<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::all();
        return view('admin.vendor.vendor', compact('vendors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required',
        ]);

        Vendor::create([
            'nama_vendor' => $request->nama_vendor,
            'alamat'      => $request->alamat,
            'telepon'     => $request->telepon,
            'status'      => 'active'
        ]);

        return back()->with('success', 'Vendor berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'nama_vendor' => $request->nama_vendor,
            'alamat'      => $request->alamat,
            'telepon'     => $request->telepon,
            'status'      => $request->status
        ]);

        return back()->with('success', 'Vendor berhasil diperbarui');
    }

    public function destroy($id)
    {
        Vendor::findOrFail($id)->delete();
        return back()->with('success', 'Vendor berhasil dihapus');
    }

    // OPTIONAL: toggle cepat
    public function toggleStatus($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->status = $vendor->status === 'active' ? 'inactive' : 'active';
        $vendor->save();

        return back();
    }
}
