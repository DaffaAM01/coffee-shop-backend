<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {

            // ================= FILTER =================
            $search = $request->search;
            $status = $request->status;
            $bulan  = $request->bulan;
            $tahun  = $request->tahun ?? now()->year;

            // ================= CARD =================
            $totalBarang      = Barang::count('*');
            $totalPendapatan  = Transaksi::sum('total');
            $totalTransaksi   = Transaksi::count('*');
            $stokMenipis      = Barang::where('stok', '<=', 5)->count();

            // ================= GRAFIK BATANG =================
            $grafikQuery = Transaksi::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(total) as pendapatan')
            )
            ->whereYear('tanggal', $tahun);

            if (!empty($bulan) && $bulan != "semua") {
                $grafikQuery->whereMonth('tanggal', $bulan);
            }

            $grafik = $grafikQuery
                ->groupBy(DB::raw('MONTH(tanggal)'))
                ->orderBy(DB::raw('MONTH(tanggal)'))
                ->get();

            // ================= GRAFIK PIE =================
            $grafikPenjualan = DB::table('detail_transaksi')
                ->join('barang', 'detail_transaksi.barang_id', '=', 'barang.id')
                ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
                ->select(
                    'barang.nama',
                    DB::raw('SUM(detail_transaksi.jumlah) as total')
                )
                ->whereYear('transaksi.tanggal', $tahun);

            if (!empty($bulan) && $bulan != "semua") {
                $grafikPenjualan->whereMonth('transaksi.tanggal', $bulan);
            }

            $grafikPenjualan = $grafikPenjualan
                ->groupBy('barang.nama')
                ->orderByDesc('total')
                ->get();

            // ================= TRANSAKSI =================
            $transaksi = Transaksi::with('detailTransaksi.barang');

            if (!empty($search)) {
                $transaksi->whereHas('detailTransaksi.barang', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            }

            if (!empty($status) && strtolower($status) != "semua") {
                $transaksi->where('status_pesanan', $status);
            }

            if (!empty($bulan) && strtolower($bulan) != "semua") {
                $transaksi->whereMonth('tanggal', $bulan);
            }

            if (!empty($tahun)) {
                $transaksi->whereYear('tanggal', $tahun);
            }

            $transaksiTerbaru = $transaksi
                ->latest('tanggal')
                ->paginate(10);


            // ================= RESPONSE =================
            return response()->json([
                'success' => true,

                'cards' => [
                    'totalBarang' => $totalBarang,
                    'totalPendapatan' => $totalPendapatan,
                    'totalTransaksi' => $totalTransaksi,
                    'stokMenipis' => $stokMenipis,
                ],

                'grafik' => $grafik,

                'grafikPenjualan' => $grafikPenjualan,

                'transaksiTerbaru' => $transaksiTerbaru,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);

        }
    }
}
