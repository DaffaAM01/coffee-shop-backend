<?php

namespace App\Http\Controllers;

use App\Http\Resources\TransaksiResource;
use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    /**
     * Menampilkan semua transaksi
     */
    public function index(Request $request)
    {
        try {

            $transaksi = Transaksi::with([
                'user',
                'detailTransaksi.barang'
                ])->latest()->get();

            return TransaksiResource::collection($transaksi)
                ->additional([
                    'success' => true,
                    'message' => 'Data transaksi berhasil diambil'
                ]);

        } catch (\Exception $e){

            return response()->json([
                'success'=>false,
                'message'=>'Gagal mengambil transaksi',
                'error'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->validate([

                'tanggal'=>'required|date',
                'tipe_transaksi'=>'required|in:Offline,Online',
                'nama_pelanggan'=>'required|string|max:100',
                'no_hp'=>'nullable|string|max:20',
                'alamat'=>'nullable|string',

                'metode_pembayaran' => 'required|in:Cash,QRIS,Transfer,COD',
                'status_pembayaran'=>'required|in:Lunas,Belum Bayar',
                'status_pesanan'=>'required|in:Pending,Diproses,Dikirim,Selesai,Dibatalkan',
                'catatan'=>'nullable|string',

                'barang'=>'required|array|min:1',
                'barang.*.barang_id'=>'required|exists:barang,id',
                'barang.*.jumlah'=>'required|integer|min:1',

            ]);

            // Hitung total
            $total = 0;

            foreach($request->barang as $item){

                $barang = Barang::findOrFail($item['barang_id']);

                if($barang->stok < $item['jumlah']){
                    throw new \Exception("Stok {$barang->nama} tidak mencukupi");
                }

                $total += $barang->harga_jual * $item['jumlah'];

            }

            // Nomor transaksi
           $now = now();

$last = Transaksi::latest('id')->first();

$noUrut = $last ? $last->id + 1 : 1;

$kode = sprintf(
    'TRX-%s-%s-%04d',
    $now->format('Ymd'),
    $now->format('His'),
    $noUrut
);

            // Simpan transaksi
            $transaksi = Transaksi::create([

                'user_id'=>auth()->id(),

                'kode_transaksi'=>$kode,

                'tanggal'=>$request->tanggal,

                'tipe_transaksi'=>$request->tipe_transaksi,

                'nama_pelanggan'=>$request->nama_pelanggan,

                'no_hp'=>$request->no_hp,

                'alamat'=>$request->alamat,

                'total'=>$total,

                'metode_pembayaran'=>$request->metode_pembayaran,

                'status_pembayaran'=>$request->status_pembayaran,

                'status_pesanan'=>$request->status_pesanan,

                'catatan'=>$request->catatan,

            ]);

            // Simpan detail transaksi
            foreach($request->barang as $item){

                $barang = Barang::findOrFail($item['barang_id']);

                DetailTransaksi::create([

                    'transaksi_id'=>$transaksi->id,

                    'barang_id'=>$barang->id,

                    'harga'=>$barang->harga_jual,

                    'jumlah'=>$item['jumlah'],

                    'subtotal'=>$barang->harga_jual * $item['jumlah']

                ]);

                $barang->decrement('stok',$item['jumlah']);

            }

            DB::commit();

            return response()->json([

                'success'=>true,

                'message'=>'Transaksi berhasil',

                'data'=>new TransaksiResource(
                    $transaksi->load('detailTransaksi.barang')
                )

            ],201);

        } catch (\Exception $e){
              \Log::error('TRANSAKSI ERROR', [
        'message' => $e->getMessage(),
        'line' => $e->getLine(),
        'file' => $e->getFile(),
        'trace' => $e->getTraceAsString(),
    ]);

            DB::rollBack();

            return response()->json([

                'success'=>false,

                'message'=>'Gagal menyimpan transaksi',

                'error'=>$e->getMessage()

            ],500);

        }
    }

    /**
     * Detail transaksi
     */
    public function show(string $id)
    {
        try {

            $transaksi = Transaksi::with('detailTransaksi.barang')
                ->findOrFail($id);

            return response()->json([

                'success'=>true,

                'message'=>'Detail transaksi',

                'data'=>new TransaksiResource($transaksi)

            ]);

        } catch (\Exception $e){

            return response()->json([

                'success'=>false,

                'message'=>'Transaksi tidak ditemukan',

                'error'=>$e->getMessage()

            ],404);

        }
    }
    public function riwayat()
{
    try {

        $transaksi = Transaksi::with([
            'detailTransaksi.barang'
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

        return response()->json([
            'success' => true,
            'data' => TransaksiResource::collection($transaksi)
        ]);

    } catch (\Exception $e) {

    DB::rollBack();

    return response()->json([
        'success' => false,
        'message' => 'Gagal menyimpan transaksi',
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ],500);

}
}
public function update(Request $request, string $id)
{
    dd($request->all());
    DB::beginTransaction();

    try {

        $request->validate([

            'tanggal' => 'required|date',
            'tipe_transaksi' => 'required|in:Offline,Online',
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',

            'metode_pembayaran' => 'required|in:Cash,QRIS,Transfer,COD',
            'status_pembayaran' => 'required|in:Lunas,Belum Bayar',
            'status_pesanan' => 'required|in:Pending,Diproses,Dikirim,Selesai,Dibatalkan',

            'catatan' => 'nullable|string',

            'barang' => 'required|array|min:1',
            'barang.*.barang_id' => 'required|exists:barang,id',
            'barang.*.jumlah' => 'required|integer|min:1',

        ]);

        $transaksi = Transaksi::with('detailTransaksi')
            ->findOrFail($id);

        /*
        ============================
        Kembalikan stok lama
        ============================
        */

        foreach ($transaksi->detailTransaksi as $detail) {

            $barang = Barang::findOrFail($detail->barang_id);

            $barang->increment('stok', $detail->jumlah);

        }

        /*
        ============================
        Hapus detail lama
        ============================
        */

        $transaksi->detailTransaksi()->delete();

        /*
        ============================
        Hitung total baru
        ============================
        */

        $total = 0;

        foreach ($request->barang as $item) {

            $barang = Barang::findOrFail($item['barang_id']);

            if ($barang->stok < $item['jumlah']) {

                throw new \Exception("Stok {$barang->nama} tidak cukup");

            }

            $subtotal = $barang->harga_jual * $item['jumlah'];

            $total += $subtotal;

        }

        /*
        ============================
        Simpan detail baru
        ============================
        */

        foreach ($request->barang as $item) {

            $barang = Barang::findOrFail($item['barang_id']);

            DetailTransaksi::create([

                'transaksi_id' => $transaksi->id,

                'barang_id' => $barang->id,

                'harga' => $barang->harga_jual,

                'jumlah' => $item['jumlah'],

                'subtotal' => $barang->harga_jual * $item['jumlah']

            ]);

            $barang->decrement('stok', $item['jumlah']);

        }

        /*
        ============================
        Update transaksi
        ============================
        */

        $transaksi->update([

            'tanggal' => $request->tanggal,

            'tipe_transaksi' => $request->tipe_transaksi,

            'nama_pelanggan' => $request->nama_pelanggan,

            'no_hp' => $request->no_hp,

            'alamat' => $request->alamat,

            'total' => $total,

            'metode_pembayaran' => $request->metode_pembayaran,

            'status_pembayaran' => $request->status_pembayaran,

            'status_pesanan' => $request->status_pesanan,

            'catatan' => $request->catatan,

        ]);

        DB::commit();

        $transaksi->load('detailTransaksi.barang');

        return response()->json([

            'success' => true,

            'message' => 'Transaksi berhasil diperbarui',

            'data' => new TransaksiResource($transaksi)

        ]);

    } catch (\Exception $e) {
          \Log::error('TRANSAKSI ERROR', [
        'message' => $e->getMessage(),
        'line' => $e->getLine(),
        'file' => $e->getFile(),
        'trace' => $e->getTraceAsString(),
    ]);

    DB::rollBack();

    return response()->json([
        'success' => false,
        'message' => 'Gagal menyimpan transaksi',
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ],500);

}
}
public function exportPdf(Request $request)
{
    $query = Transaksi::query();

    if ($request->search) {

        $query->where(function ($q) use ($request) {

            $q->where('kode_transaksi', 'like', "%{$request->search}%")
              ->orWhere('nama_pelanggan', 'like', "%{$request->search}%");

        });

    }

    $transaksi = $query
        ->latest()
        ->get();

    $pdf = Pdf::loadView('pdf.transaksi', [

        'transaksi' => $transaksi

    ]);

    $pdf->setPaper('A4', 'landscape');

    return $pdf->download('Laporan_Transaksi.pdf');
}
public function exportExcel(Request $request)
{
    return Excel::download(
        new TransaksiExport($request->search),
        'Laporan_Transaksi.xlsx'
    );
}
public function destroy($id)
{
    DB::beginTransaction();

    try {

        $transaksi = Transaksi::with('detailTransaksi')
            ->findOrFail($id);

        foreach ($transaksi->detailTransaksi as $detail) {

            $barang = Barang::findOrFail($detail->barang_id);

            $barang->increment('stok', $detail->jumlah);

        }

        $transaksi->detailTransaksi()->delete();

        $transaksi->delete();

        DB::commit();

        return response()->json([

            'success' => true,

            'message' => 'Transaksi berhasil dihapus'

        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([

            'success' => false,

            'message' => 'Gagal menghapus transaksi',

            'error' => $e->getMessage()

        ],500);

    }
}
    /**
     * Hapus transaksi
     */
    /**
 * Cetak Struk Transaksi
 */
public function printStruk($id)
{
    try {

        $transaksi = Transaksi::with([
            'user',
            'detailTransaksi.barang'
        ])->findOrFail($id);

        return view('print.struk', compact('transaksi'));

    } catch (\Exception $e) {

        abort(404, 'Transaksi tidak ditemukan');

    }
}
}

