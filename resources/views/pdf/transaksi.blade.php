<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#333;
        }

        h2{
            margin:0;
            text-align:center;
        }

        h4{
            margin:5px 0 20px;
            text-align:center;
            color:#777;
            font-weight:normal;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#d97706;
            color:white;
            padding:8px;
            border:1px solid #000;
            text-align:center;
        }

        td{
            border:1px solid #000;
            padding:6px;
        }

        .text-center{
            text-align:center;
        }

        .text-right{
            text-align:right;
        }

        .summary{
            width:40%;
            margin-top:25px;
            margin-left:auto;
        }

        .summary td{
            padding:8px;
        }

        .summary .title{
            background:#d97706;
            color:white;
            font-weight:bold;
            text-align:center;
        }

        .footer{
            margin-top:35px;
            text-align:right;
            font-size:11px;
            color:#666;
        }

    </style>

</head>

<body>

<h2>TOKO ABC</h2>

<h4>Laporan Transaksi</h4>

<table style="margin-bottom:20px;border:none;">

<tr style="border:none;">

<td style="border:none;">
Tanggal Cetak :
{{ now()->format('d-m-Y H:i') }}
</td>

<td style="border:none;text-align:right;">
Jumlah Data :
{{ $transaksi->count() }}
</td>

</tr>

</table>

<table>

<thead>

<tr>

<th>No</th>
<th>Kode</th>
<th>Tanggal</th>
<th>Pelanggan</th>
<th>Tipe</th>
<th>Metode</th>
<th>Status Bayar</th>
<th>Status Pesanan</th>
<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($transaksi as $item)

<tr>

<td class="text-center">
{{ $loop->iteration }}
</td>

<td>
{{ $item->kode_transaksi }}
</td>

<td class="text-center">
{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
</td>

<td>
{{ $item->nama_pelanggan }}
</td>

<td class="text-center">
{{ $item->tipe_transaksi }}
</td>

<td class="text-center">
{{ $item->metode_pembayaran }}
</td>

<td class="text-center">
{{ $item->status_pembayaran }}
</td>

<td class="text-center">
{{ $item->status_pesanan }}
</td>

<td class="text-right">
Rp {{ number_format($item->total,0,',','.') }}
</td>

</tr>

@endforeach

</tbody>

</table>

<table class="summary">

<tr>

<td colspan="2" class="title">

RINGKASAN

</td>

</tr>

<tr>

<td>Total Transaksi</td>

<td class="text-right">

{{ $transaksi->count() }}

</td>

</tr>

<tr>

<td>Total Pendapatan</td>

<td class="text-right">

Rp {{ number_format($transaksi->sum('total'),0,',','.') }}

</td>

</tr>

<tr>

<td>Transaksi Online</td>

<td class="text-right">

{{ $transaksi->where('tipe_transaksi','Online')->count() }}

</td>

</tr>

<tr>

<td>Transaksi Offline</td>

<td class="text-right">

{{ $transaksi->where('tipe_transaksi','Offline')->count() }}

</td>

</tr>

<tr>

<td>Lunas</td>

<td class="text-right">

{{ $transaksi->where('status_pembayaran','Lunas')->count() }}

</td>

</tr>

<tr>

<td>Belum Bayar</td>

<td class="text-right">

{{ $transaksi->where('status_pembayaran','Belum Bayar')->count() }}

</td>

</tr>

</table>

<div class="footer">

Dicetak pada {{ now()->format('d-m-Y H:i:s') }}

</div>

</body>

</html>
