<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Barang;
use App\Models\Vendor;
use Auth;
use DB;
use PDF;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barang   = Barang::all();
        $vendor   = Vendor::all();
        $riwayat  = BarangMasuk::with('detail.barang','vendor')
                    ->orderBy('created_at','desc')->get();

        return view('admin.barangmasuk.barangmasuk', compact(
            'barang','vendor','riwayat'
        ));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $barangMasuk = BarangMasuk::create([
                'tanggal_masuk' => date('Y-m-d'),
                'vendor_id'     => $request->vendor_id,
                'user_id'       => Auth::id()
            ]);

            DetailBarangMasuk::create([
                'id_det_masuk' => $barangMasuk->id,
                'barang_id'    => $request->barang_id,
                'jumlah'       => $request->jumlah,
                'harga_beli'   => $request->harga_beli
            ]);

            // update stok barang
            $barang = Barang::find($request->barang_id);
            $barang->stok += $request->jumlah;
            $barang->save();
        });

        return redirect()->back()->with('success','Barang masuk berhasil disimpan');
    }

    public function destroy($id)
    {
        \DB::beginTransaction();
        try {
            \DB::table('detail_barang_masuk')
                ->where('id_det_masuk', $id)
                ->delete();

            \DB::table('barang_masuk')
                ->where('id', $id)
                ->delete();

            \DB::commit();
            return back()->with('success', 'Transaksi barang masuk berhasil dihapus');
        } catch (\Exception $e) {
            \DB::rollback();
            return back()->with('error', 'Gagal menghapus transaksi');
        }
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'file_bukti' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);

        if ($request->hasFile('file_bukti')) {

            $path = $request->file('file_bukti')
                ->store('bukti_barang_masuk', 'public');

            $barangMasuk->file_bukti = $path;
            $barangMasuk->save();
        }

        return back()->with('success', 'Bukti berhasil diupload');
    }


}
