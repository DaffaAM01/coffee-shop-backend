<?php

namespace App\Http\Controllers;
use App\Http\Resources\BarangResource;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\BarangExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller
{
    /**
     * Menampilkan semua data barang
     */
    public function index(Request $request)
    {
        try {

            if (!$request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data hanya dapat diakses dalam format JSON'
                ], 406);
            }

            $barang = Barang::orderBy('id', 'asc')->get();

            return BarangResource::collection($barang)
                  ->additional([
                'success' => true,
                'message' => 'Data barang berhasil diambil',
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data barang',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Menambahkan barang
     */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'nama' => 'required|string|max:255',
                'kategori' => 'required|string|max:255',
                'harga_jual' => 'required|numeric',
                'harga_beli' => 'required|numeric',
                'stok' => 'required|integer',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $gambar = null;

            if ($request->hasFile('gambar')) {

                $gambar = $request->file('gambar')
                    ->store('barang', 'public');

            }

            $barang = Barang::create([
                'nama' => $request->nama,
                'kategori' => $request->kategori,
                'harga_jual' => $request->harga_jual,
                'harga_beli' => $request->harga_beli,
                'stok' => $request->stok,
                'deskripsi' => $request->deskripsi,
                'gambar' => $gambar
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan',
                'data' => new BarangResource($barang)
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan barang',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Detail barang
     */
    public function show(string $id)
    {
        try {

            $barang = Barang::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail barang',
                'data' => new BarangResource($barang)
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);

        }
    }

    /**
     * Update barang
     */
    public function update(Request $request, string $id)
    {
        try {

            $barang = Barang::findOrFail($id);

            $request->validate([
                'nama' => 'required|string|max:255',
                'kategori' => 'required|string|max:255',
                'harga_beli' => 'required|numeric',
                'harga_jual' => 'required|numeric',
                'stok' => 'required|integer',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($request->hasFile('gambar')) {

                if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {

                    Storage::disk('public')->delete($barang->gambar);

                }

                $barang->gambar = $request->file('gambar')
                    ->store('barang', 'public');

            }

            $barang->update([
                'nama' => $request->nama,
                'kategori' => $request->kategori,
                'harga_beli' => $request->harga_beli,
                'harga_jual' => $request->harga_jual,
                'stok' => $request->stok,
                'deskripsi' => $request->deskripsi,
                'gambar' => $barang->gambar
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil diupdate',
                'data' => new BarangResource($barang)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate barang',
                'error' => $e->getMessage()
            ], 500);

        }
    }
public function exportExcel(Request $request)
{
    return Excel::download(
        new BarangExport($request->search),
        'Data_Barang.xlsx'
    );
}
public function exportPdf(Request $request)
{
    $search = $request->search;

    $barang = Barang::query();

    if ($search) {

        $barang->where(function ($q) use ($search) {

            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('kategori', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%")
              ->orWhere('harga_beli', 'like', "%{$search}%")
              ->orWhere('harga_jual', 'like', "%{$search}%")
              ->orWhere('stok', 'like', "%{$search}%");

        });

    }

    $barang = $barang
        ->orderBy('kategori')
        ->orderBy('nama')
        ->get();

    $pdf = Pdf::loadView('pdf.barang',[
        'barang'=>$barang,
        'totalStok'=>$barang->sum('stok'),
        'totalHargaBeli'=>$barang->sum('harga_beli'),
        'totalHargaJual'=>$barang->sum('harga_jual'),
    ]);

    return $pdf->download('Data_Barang.pdf');
}
    /**
     * Hapus barang
     */
    public function destroy(string $id)
    {
        try {

            $barang = Barang::findOrFail($id);

            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {

                Storage::disk('public')->delete($barang->gambar);

            }

            $barang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil dihapus'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus barang',
                'error' => $e->getMessage()
            ], 500);

        }
    }
}
