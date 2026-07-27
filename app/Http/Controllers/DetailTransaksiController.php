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
public function exportExcel($id)
{
    return Excel::download(
        new DetailTransaksiExport($id),
        'Detail_Transaksi.xlsx'
    );
}
public function exportPdf($id)
{
    $transaksi = Transaksi::with([
        'detailTransaksi.barang'
    ])->findOrFail($id);

    $pdf = Pdf::loadView(
        'pdf.detail_transaksi',
        compact('transaksi')
    );

    return $pdf->download(
        'Detail_Transaksi_'.$transaksi->kode_transaksi.'.pdf'
    );
}
}
