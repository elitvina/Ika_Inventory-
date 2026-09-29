<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanBarangMasukController extends Controller
{
    
       public function index(Request $request)
    {
        $query = DB::table('view_laporan_barang_masuk');

        // FILTER HARIAN
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_masuk', $request->tanggal);
        }

        // FILTER BULANAN
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_masuk', substr($request->bulan, 5, 2))
                  ->whereYear('tanggal_masuk', substr($request->bulan, 0, 4));
        }

        $laporan = $query->get();

        // Ringkasan
        $totalTransaksi = $laporan->count();
        $totalItem = $laporan->sum('jumlah');
        $jenisBarang = $laporan->unique('kode_barang')->count();

        return view('admin.laporan.barang_masuk', compact(
            'laporan',
            'totalTransaksi',
            'totalItem',
            'jenisBarang'
        ));
    }
        
    
   public function exportPdf(Request $request)
    {
        $query = DB::table('view_laporan_barang_masuk');

        // FILTER HARIAN
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_masuk', $request->tanggal);
        }

        // FILTER BULANAN
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_masuk', substr($request->bulan, 5, 2))
                ->whereYear('tanggal_masuk', substr($request->bulan, 0, 4));
        }

        $data = $query->get();
        $user = Auth::user();
        $tanggalCetak = now()->format('d-m-Y');
        $namaFile = "Laporan_Barang_Masuk_{$tanggalCetak}.pdf";

        $pdf = PDF::loadView(
            'admin.laporan.barang_masuk_pdf',
            compact('data', 'user', 'tanggalCetak')
        )->setPaper('A4', 'portrait');

        return $pdf->download($namaFile);
    }

    // ================= EXPORT CSV BARANG MASUK =================
    public function exportCsv(Request $request)
    {
        $query = DB::table('view_laporan_barang_masuk');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_masuk', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_masuk', substr($request->bulan, 5, 2))
                ->whereYear('tanggal_masuk', substr($request->bulan, 0, 4));
        }

        $data = $query->get();

        $response = new StreamedResponse(function () use ($data) {

            $handle = fopen('php://output', 'w');

            // BOM UTF-8 supaya rapi di Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            $delimiter = ';';

            fputcsv($handle, [
                'Tanggal',
                'Kode Barang',
                'Nama Barang',
                'Vendor',
                'Jumlah',
                'Harga Beli',
                'Total Harga'
            ], $delimiter);

            foreach ($data as $row) {
                fputcsv($handle, [
                    date('d-m-Y', strtotime($row->tanggal_masuk)),
                    $row->kode_barang,
                    $row->nama_barang,
                    $row->nama_vendor,
                    number_format($row->jumlah, 0, ',', '.'),
                    number_format($row->harga_beli, 0, ',', '.'),
                    number_format($row->total_harga, 0, ',', '.')
                ], $delimiter);
            }

            fclose($handle);
        });

        $filename = 'laporan_barang_masuk_' . date('Ymd_His') . '.csv';

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }


}
