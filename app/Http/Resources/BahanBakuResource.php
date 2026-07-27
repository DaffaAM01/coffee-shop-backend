<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BahanBakuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'kode_bahan' => $this->kode_bahan,
            'nama_bahan'        => $this->nama_bahan,
            'kategori'          => $this->kategori,
            'stok'              => (int) $this->stok,
            'satuan'            => $this->satuan,
            'harga_beli'        => (float) $this->harga_beli,
            'minimal_stok'      => (int) $this->minimal_stok,
            'status_stok'       => $this->stok <= $this->minimal_stok
                                    ? 'Stok Menipis'
                                    : 'Stok Aman',
            'created_at'        => optional($this->created_at)->format('d-m-Y H:i:s'),
            'updated_at'        => optional($this->updated_at)->format('d-m-Y H:i:s'),
        ];
    }
}
