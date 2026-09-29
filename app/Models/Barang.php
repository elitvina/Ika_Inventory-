<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'satuan',
        'stok',
        'stok_minimal',
        'harga'
    ];

    public function getStatusStokAttribute()
    {
        if ($this->stok == 0) {
            return 'habis';
        } elseif ($this->stok <= $this->stok_minimal) {
            return 'rendah';
        }
        return 'normal';
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailBarangMasuk()
    {
        return $this->hasMany(DetailBarangMasuk::class);
    }

    public function detailBarangKeluar()
    {
        return $this->hasMany(DetailBarangKeluar::class);
    }
}
