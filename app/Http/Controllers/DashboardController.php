<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();

        $totalNilaiStok = Barang::select(
            DB::raw('SUM(stok * harga) as total')
        )->value('total');

        $stokRendah = Barang::whereColumn('stok', '<=', 'stok_minimal')
        ->where('stok', '>', 0)
        ->count();

        $stokHabis = Barang::where('stok', 0)->count();

        $peringatanStok = Barang::whereColumn('stok', '<=', 'stok_minimal')->get();
        
        $barangMasukTerbaru = BarangMasuk::latest()->take(5)->get();
        $barangKeluarTerbaru = BarangKeluar::latest()->take(5)->get();

        return view('Dashboard.index', compact(
            'totalBarang',
            'totalNilaiStok',
            'stokRendah',
            'stokHabis',
            'peringatanStok',
            'barangMasukTerbaru',
            'barangKeluarTerbaru'
        ));
    }
}
