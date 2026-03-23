<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    protected $fillable = [
        'nama_sepatu',
        'nama_brand',
        'warna',
        'harga',
        'stok',
        'nama_pembeli',
        'pesan_pembeli',
        'gambar'
    ];
}
