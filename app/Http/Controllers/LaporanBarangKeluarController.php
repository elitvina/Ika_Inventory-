<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanBarangKeluarController extends Controller
{
    // ================= INDEX + FILTER =================
    public function index(Request $request)
    {
        $query = DB::table('view_laporan_barang_keluar');

        // FILTER HARIAN
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_keluar', $request->tanggal);
        }

        // FILTER BULANAN
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_keluar', substr($request->bulan, 5, 2))
                  ->whereYear('tanggal_keluar', substr($request->bulan, 0, 4));
        }

        $laporan = $query->get();

        $totalTransaksi = $laporan->count();
        $totalItem = $laporan->sum('jumlah');
        $jenisBarang = $laporan->unique('kode_barang')->count();

        return view('admin.laporan.barang_keluar', compact(
            'laporan',
            'totalTransaksi',
            'totalItem',
            'jenisBarang'
        ));
    }

    // ================= EXPORT PDF =================
    public function exportPdf(Request $request)
    {
        $query = DB::table('view_laporan_barang_keluar');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_keluar', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_keluar', substr($request->bulan, 5, 2))
                  ->whereYear('tanggal_keluar', substr($request->bulan, 0, 4));
        }

        $data = $query->get();
        $user = Auth::user();
        $tanggalCetak = now()->format('d-m-Y');
        $namaFile = "Laporan_Barang_Keluar_{$tanggalCetak}.pdf";

        $pdf = PDF::loadView(
            'admin.laporan.barang_keluar_pdf',
            compact('data', 'user', 'tanggalCetak')
        )->setPaper('A4', 'portrait');

        return $pdf->download($namaFile);
    }

    // ================= EXPORT CSV BARANG KELUAR =================
    public function exportCsv(Request $request)
    {
        $query = DB::table('view_laporan_barang_keluar');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_keluar', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_keluar', substr($request->bulan, 5, 2))
                ->whereYear('tanggal_keluar', substr($request->bulan, 0, 4));
        }

        $data = $query->get();

        $response = new StreamedResponse(function () use ($data) {

            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            $delimiter = ';';

            fputcsv($handle, [
                'Tanggal Keluar',
                'Kode Barang',
                'Nama Barang',
                'Tujuan',
                'Jumlah',
                'Keterangan',
                'User'
            ], $delimiter);

            foreach ($data as $row) {
                fputcsv($handle, [
                    date('d-m-Y', strtotime($row->tanggal_keluar)),
                    $row->kode_barang,
                    $row->nama_barang,
                    $row->tujuan,
                    number_format($row->jumlah, 0, ',', '.'),
                    $row->keterangan,
                    $row->user_input
                ], $delimiter);
            }

            fclose($handle);
        });

        $filename = 'laporan_barang_keluar_' . date('Ymd_His') . '.csv';

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }

}
