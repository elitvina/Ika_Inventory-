<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;
use PDF;
use App\Models\LaporanStok;
use App\Models\Kategori;

class LaporanStokController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanStok::query();

        // Filter status stok
        if ($request->filled('status')) {
            $query->where('status_stok', ucfirst($request->status));
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('nama_kategori', $request->kategori);
        }

        $data = $query->get();

        return view('admin.laporan.stok', [
            'stok'        => $data,
            'kategori'    => Kategori::all(),
            'normal'      => $data->where('status_stok', 'Normal')->count(),
            'rendah'      => $data->where('status_stok', 'Rendah')->count(),
            'habis'       => $data->where('status_stok', 'Habis')->count(),
            'totalNilai'  => $data->sum('total_nilai'),
        ]);
    }

    // ===== EXPORT PDF =====
    public function exportPdf()
    {
        $data = LaporanStok::all();
        $user = Auth::user();
        $tanggal = Carbon::now()->format('Y-m-d');
        $namaFile = "Laporan_Stok_{$tanggal}.pdf";

        // HITUNG TOTAL NILAI
        $totalNilai = $data->sum('total_nilai');

        $pdf = PDF::loadView(
            'admin.laporan.stok_pdf',
            compact('data', 'user', 'totalNilai')
        )->setPaper('A4', 'portrait');

        return $pdf->download($namaFile);
    }


    // ===== EXPORT CSV =====
    public function exportCsv()
    {
        $data = LaporanStok::all();

        $response = new StreamedResponse(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Satuan',
                'Stok',
                'Harga',
                'Total Nilai',
                'Status'
            ]);

            foreach ($data as $row) {
                fputcsv($handle, [
                    $row->kode_barang,
                    $row->nama_barang,
                    $row->nama_kategori,
                    $row->satuan,
                    $row->stok,
                    $row->harga,
                    $row->total_nilai,
                    $row->status_stok
                ]);
            }

            fclose($handle);
        });

        $filename = 'laporan_stok' . date('Ymd_His') . '.csv';
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set(
            'Content-Disposition',
            'attachment; filename="laporan_stok.csv"'
        );

        return $response;
    }
    
}
