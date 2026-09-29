<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBarangKeluar extends Model
{
    protected $table = 'detail_barang_keluar';

    protected $fillable = [
        'id_det_keluar',
        'barang_id',
        'jumlah',
        'keterangan'
    ];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'id_det_keluar');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
