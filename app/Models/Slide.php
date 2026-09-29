<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $table = 'slides'; // Sesuaikan dengan nama tabel di database

    protected $fillable = [
        'images', 'caption_title', 'caption_content',
        // Tambahkan kolom-kolom lain yang perlu diisi secara massal
    ];

    // Tambahkan relasi atau method lain yang diperlukan di sini
}
