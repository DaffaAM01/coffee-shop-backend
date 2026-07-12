<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransaksiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_transaksi' => $this->kode_transaksi,
            'tanggal' => $this->tanggal->format('Y-m-d'),
            'tipe_transaksi' => $this->tipe_transaksi,
            'detail_transaksi' => DetailTransaksiResource::collection(
                $this->whenLoaded('detailTransaksi')
            ),
            'nama_pelanggan' => $this->nama_pelanggan,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
            // Data barang
            'nama' => $this->barang?->nama,
            'kategori' => $this->barang?->kategori,
            'stok' => $this->barang?->stok,

            'harga' => $this->harga,
            'total' => $this->total,

            'metode_pembayaran' => $this->metode_pembayaran,
            'status_pembayaran' => $this->status_pembayaran,
            'status_pesanan' => $this->status_pesanan,

            'catatan' => $this->catatan,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
