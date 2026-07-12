<?php

namespace App\Models;

use App\Models\DetailTransaksi;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table='transaksi';

protected $fillable = [
    'user_id',
    'kode_transaksi',
    'tanggal',
    'tipe_transaksi',
    'nama_pelanggan',
    'no_hp',
    'alamat',
    'total',
    'metode_pembayaran',
    'status_pembayaran',
    'status_pesanan',
    'catatan',
];
    protected $casts = [
       'tanggal' => 'date',
       'total' => 'decimal:2',
    ];
    public function detailTransaksi()
{
    return $this->hasMany(DetailTransaksi::class);
}
    public function user()
{
    return $this->belongsTo(User::class);
}
}
