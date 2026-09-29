<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Barang;
use Auth;
use DB;
use PDF;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barang  = Barang::all();
        $riwayat = BarangKeluar::with('detail.barang')
                    ->orderBy('created_at','desc')->get();

        return view('admin.barangkeluar.barangkeluar', compact(
            'barang','riwayat'
        ));
    }

    public function store(Request $request)
    {
        $barang = Barang::findOrFail($request->barang_id);

        // validasi stok
        if ($request->jumlah > $barang->stok) {
            return back()->with('error','Stok tidak mencukupi');
        }

        DB::transaction(function () use ($request, $barang) {

            $barangKeluar = BarangKeluar::create([
                'tanggal_keluar' => date('Y-m-d'),
                'tujuan'         => $request->tujuan,
                'user_id'        => Auth::id()
            ]);

            DetailBarangKeluar::create([
                'id_det_keluar' => $barangKeluar->id,
                'barang_id'     => $request->barang_id,
                'jumlah'        => $request->jumlah,
                'keterangan'    => $request->keterangan
            ]);

            // kurangi stok
            $barang->stok -= $request->jumlah;
            $barang->save();
        });

        return redirect()->back()->with('success','Barang keluar berhasil disimpan');
    }

    public function destroy($id)
    {
        \DB::beginTransaction();
        try {
            \DB::table('detail_barang_keluar')
                ->where('id_det_keluar', $id)
                ->delete();

            \DB::table('barang_keluar')
                ->where('id', $id)
                ->delete();

            \DB::commit();
            return back()->with('success', 'Transaksi barang keluar berhasil dihapus');
        } catch (\Exception $e) {
            \DB::rollback();
            return back()->with('error', 'Gagal menghapus transaksi');
        }
    }

    public function nota($id)
    {
        $data = \DB::table('barang_keluar')
            ->join('users', 'barang_keluar.user_id', '=', 'users.id')
            ->where('barang_keluar.id', $id)
            ->select(
                'barang_keluar.*',
                'users.name as nama_user'
            )->first();

        $detail = \DB::table('detail_barang_keluar')
            ->join('barang', 'detail_barang_keluar.barang_id', '=', 'barang.id')
            ->where('detail_barang_keluar.id_det_keluar', $id)
            ->select(
                'barang.nama_barang',
                'detail_barang_keluar.jumlah',
                'detail_barang_keluar.keterangan'
            )->get();
        $user = Auth::user();
        $tanggalCetak = now()->format('d-m-Y');
        $namaFile = "nota_barang_keluar_{$tanggalCetak}.pdf";

        $pdf = PDF::loadView(
            'admin.barangkeluar.nota',
            compact('data', 'detail')
        )->setPaper('A4', 'landscape');

        return $pdf->download($namaFile);
    }

}
