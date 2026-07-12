<?php

namespace App\Http\Controllers;
use App\Exports\DetailTransaksiExport;
use App\Exports\TransaksiExport;
use App\Http\Resources\DetailTransaksiResource;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DetailTransaksiController extends Controller
{
    /**
     * Menampilkan seluruh detail transaksi
     */
    public function index(Request $request)
    {
        try {

            $detail = DetailTransaksi::with([
                'barang',
                'transaksi'
            ])->latest()->get();

            return DetailTransaksiResource::collection($detail)
                ->additional([
                    'success' => true,
                    'message' => 'Data detail transaksi berhasil diambil'
                ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ],500);

        }
    }
    /**
     * Menampilkan detail berdasarkan id
     */
    public function show(string $id)
    {
        try {

            $detail = DetailTransaksi::with([
                'barang',
                'transaksi'
            ])->findOrFail($id);

            return response()->json([
                'success'=>true,
                'message'=>'Detail transaksi ditemukan',
                'data'=>new DetailTransaksiResource($detail)
            ]);

        } catch (\Exception $e){

            return response()->json([
                'success'=>false,
                'message'=>'Data tidak ditemukan',
                'error'=>$e->getMessage()
            ],404);

        }
    }
   public function exportExcel(Request $request)
{
    return Excel::download(
        new TransaksiExport($request->search),
        'Laporan_Transaksi_' . now()->format('Ymd_His') . '.xlsx'
    );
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

        'transaksi'       => $transaksi,

        'totalPendapatan' => $transaksi->sum('total'),

        'totalTransaksi'  => $transaksi->count(),

        'lunas'           => $transaksi
                                ->where('status_pembayaran','Lunas')
                                ->count(),

        'belumBayar'      => $transaksi
                                ->where('status_pembayaran','Belum Bayar')
                                ->count(),

        'online'          => $transaksi
                                ->where('tipe_transaksi','Online')
                                ->count(),

        'offline'         => $transaksi
                                ->where('tipe_transaksi','Offline')
                                ->count(),

    ]);

    return $pdf->download(
        'Laporan_Transaksi_' . now()->format('Ymd_His') . '.pdf'
    );
}
}
