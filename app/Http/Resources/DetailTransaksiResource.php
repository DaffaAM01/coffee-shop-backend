<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailTransaksiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'barang' => [
                'id' => $this->barang->id,
                'nama' => $this->barang->nama,
                'gambar' => $this->barang->gambar,
                'kategori' => $this->barang->kategori,
            ],

            'harga' => $this->harga,

            'jumlah' => $this->jumlah,

            'subtotal' => $this->subtotal,
        ];
    }
}
