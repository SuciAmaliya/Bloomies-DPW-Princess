<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'mst_produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk',
        'jenis_buket',
        'harga',
        'stok',
        'keterangan',
        'gambar',
    ];
}