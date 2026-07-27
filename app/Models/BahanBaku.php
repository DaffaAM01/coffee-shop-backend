<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $fillable = [
        'nama_bahan',
         'kode_bahan',
        'kategori',
        'satuan',
        'stok',
        'stok_minimal',
        'harga_beli',
        'keterangan',
    ];

    protected $casts = [
        'stok' => 'decimal:2',
        'stok_minimal' => 'decimal:2',
        'harga_beli' => 'decimal:2',
    ];
}
