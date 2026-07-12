<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:monospace;
        }

        body{
            width:80mm;
            margin:auto;
            padding:10px;
            color:#000;
            background:#fff;
            font-size:12px;
        }

        .center{
            text-align:center;
        }

        .bold{
            font-weight:bold;
        }

        .mb5{
            margin-bottom:5px;
        }

        .mb10{
            margin-bottom:10px;
        }

        .line{
            border-top:1px dashed #000;
            margin:8px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            text-align:left;
            padding-bottom:3px;
        }

        td{
            vertical-align:top;
            padding:2px 0;
        }

        .right{
            text-align:right;
        }

        .info td:first-child{
            width:80px;
        }

        .total td{
            padding:3px 0;
        }

        .grand-total{
            font-size:15px;
            font-weight:bold;
            border-top:1px dashed black;
            border-bottom:1px dashed black;
        }

        @media print{

            body{
                margin:0;
            }

            @page{
                margin:5mm;
            }

        }
    </style>

</head>

<body>

    {{-- ========================= --}}
    {{-- HEADER TOKO --}}
    {{-- ========================= --}}

    <div class="center">

        <div class="bold" style="font-size:18px;">
            TOKO ABC
        </div>

        <div>
            Jl. Mawar No. 123 Blitar
        </div>

        <div>
            Telp. 0812-3456-7890
        </div>

    </div>

    <div class="line"></div>

    {{-- ========================= --}}
    {{-- INFORMASI TRANSAKSI --}}
    {{-- ========================= --}}

    <table class="info">

        <tr>
            <td>Kode</td>
            <td>: {{ $transaksi->kode_transaksi }}</td>
        </tr>

       <tr>
    <td>Tanggal</td>
    <td>:
        {{ $transaksi->created_at->format('d-m-Y H:i:s') }}
    </td>
</tr>

        <tr>
            <td>Kasir</td>
            <td>: {{ $transaksi->user->name ?? '-' }}</td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td>: {{ $transaksi->nama_pelanggan }}</td>
        </tr>

        @if($transaksi->tipe_transaksi == 'Online')

        <tr>
            <td>No HP</td>
            <td>: {{ $transaksi->no_hp }}</td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>: {{ $transaksi->alamat }}</td>
        </tr>

        @endif

    </table>

    <div class="line"></div>

    {{-- ========================= --}}
    {{-- DETAIL BARANG --}}
    {{-- ========================= --}}

    <table>

        <thead>

            <tr>

                <th>Barang</th>

                <th class="right">Qty</th>

                <th class="right">Harga</th>

                <th class="right">Sub</th>

            </tr>

        </thead>

        <tbody>

          @foreach($transaksi->detailTransaksi as $item)

<tr>
    <td colspan="4">
        {{ $item->barang->nama }}
    </td>
</tr>

<tr>
    <td></td>

    <td colspan="2">
        {{ $item->jumlah }}
        x
        {{ number_format($item->harga,0,',','.') }}
    </td>

    <td class="right">
        {{ number_format($item->subtotal,0,',','.') }}
    </td>
</tr>

@endforeach

        </tbody>

    </table>

    <div class="line"></div>

    {{-- ========================= --}}
    {{-- RINGKASAN --}}
    {{-- ========================= --}}

    <table class="total">

        <tr>

            <td>Total Item</td>

            <td class="right">
                {{ $transaksi->detailTransaksi->count() }}
            </td>

        </tr>

        <tr>

            <td>Total Qty</td>

            <td class="right">
                {{ $transaksi->detailTransaksi->sum('jumlah') }}
            </td>

        </tr>

        <tr class="grand-total">

            <td>Total Bayar</td>

            <td class="right">
                Rp {{ number_format($transaksi->total,0,',','.') }}
            </td>

        </tr>

    </table>

    <div class="line"></div>

    {{-- ========================= --}}
    {{-- PEMBAYARAN --}}
    {{-- ========================= --}}

    <table class="info">

        <tr>

            <td>Metode</td>

            <td>: {{ $transaksi->metode_pembayaran }}</td>

        </tr>

        <tr>

            <td>Pembayaran</td>

            <td>: {{ $transaksi->status_pembayaran }}</td>

        </tr>

        <tr>

            <td>Pesanan</td>

            <td>: {{ $transaksi->status_pesanan }}</td>

        </tr>

    </table>

    @if($transaksi->catatan)

        <div class="line"></div>

        <div class="bold mb5">

            Catatan

        </div>

        <div>

            {{ $transaksi->catatan }}

        </div>

    @endif

    <div class="line"></div>

    {{-- ========================= --}}
    {{-- FOOTER --}}
    {{-- ========================= --}}

    <div class="center">

        <div class="bold mb5">

            Terima Kasih

        </div>

        <div>

            Selamat Berbelanja Kembali

        </div>

    </div>

    <script>
window.onload = function () {

    window.print();

    window.onafterprint = function () {
        window.close();
    };

}
</script>

</body>

</html>
