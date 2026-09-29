<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBarangMasuk extends Model
{
    protected $table = 'detail_barang_masuk';

    protected $fillable = [
        'id_det_masuk',
        'barang_id',
        'jumlah',
        'harga_beli'
    ];

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class, 'id_det_masuk');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
