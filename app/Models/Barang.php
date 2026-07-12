<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = [
        'nama',
        'kategori',
        'gambar',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'stok',
    ];
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
