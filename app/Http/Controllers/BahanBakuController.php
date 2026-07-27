<?php

namespace App\Http\Controllers;

use App\Http\Resources\BahanBakuResource;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    /**
     * Menampilkan seluruh data bahan baku
     */
    public function index()
    {
        try {

            $bahan = BahanBaku::latest()->get();

            return BahanBakuResource::collection($bahan)
                ->additional([
                    'success' => true,
                    'message' => 'Data bahan baku berhasil diambil'
                ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Menyimpan bahan baku baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        try {
            // ===============================
// Generate Kode Bahan
// ===============================

$tanggal = now()->format('Ymd');

$last = BahanBaku::where('kode_bahan', 'like', "BB-$tanggal-%")
    ->latest('id')
    ->first();

if ($last) {
    $lastNumber = (int) substr($last->kode_bahan, -4);
    $urut = $lastNumber + 1;
} else {
    $urut = 1;
}

$validated['kode_bahan'] = sprintf(
    'BB-%s-%04d',
    $tanggal,
    $urut
);

            $bahan = BahanBaku::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Bahan baku berhasil ditambahkan',
                'data' => new BahanBakuResource($bahan)
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan bahan baku',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Menampilkan detail bahan baku
     */
    public function show(string $id)
    {
        try {

            $bahan = BahanBaku::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail bahan baku berhasil diambil',
                'data' => new BahanBakuResource($bahan)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Data bahan baku tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);

        }
    }

    /**
     * Mengubah data bahan baku
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        try {

            $bahan = BahanBaku::findOrFail($id);

            $bahan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Bahan baku berhasil diperbarui',
                'data' => new BahanBakuResource($bahan)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui bahan baku',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Menghapus bahan baku
     */
    public function destroy(string $id)
    {
        try {

            $bahan = BahanBaku::findOrFail($id);

            $bahan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Bahan baku berhasil dihapus'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus bahan baku',
                'error' => $e->getMessage()
            ], 500);

        }
    }
}
