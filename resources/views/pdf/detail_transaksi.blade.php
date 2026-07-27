<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Detail Transaksi</title>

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

.subtitle{

    text-align:center;
    margin-bottom:20px;

}

.info{

    width:100%;
    margin-bottom:20px;

}

.info td{

    padding:4px;

}

table{

    width:100%;
    border-collapse:collapse;

}

table th{

    background:#D97706;
    color:white;
    border:1px solid #000;
    padding:8px;

}

table td{

    border:1px solid #000;
    padding:7px;

}

.text-right{

    text-align:right;

}

.text-center{

    text-align:center;

}

.total{

    margin-top:15px;
    width:40%;
    float:right;

}

.total td{

    border:1px solid #000;
    padding:8px;

}

.footer{

    margin-top:70px;
    text-align:right;
    font-size:11px;

}

</style>

</head>

<body>

<h2>TOKO ABC</h2>

<div class="subtitle">

DETAIL TRANSAKSI PENJUALAN

</div>

<table class="info">

<tr>

<td width="25%">Kode Transaksi</td>

<td width="35%">: {{ $transaksi->kode_transaksi }}</td>

<td width="20%">Tanggal</td>

<td>: {{ $transaksi->tanggal }}</td>

</tr>

<tr>

<td>Nama Pelanggan</td>

<td>: {{ $transaksi->nama_pelanggan }}</td>

<td>Jenis</td>

<td>: {{ $transaksi->tipe_transaksi }}</td>

</tr>

<tr>

<td>No HP</td>

<td>: {{ $transaksi->no_hp ?? '-' }}</td>

<td>Status Pesanan</td>

<td>: {{ $transaksi->status_pesanan }}</td>

</tr>

<tr>

<td>Metode Bayar</td>

<td>: {{ $transaksi->metode_pembayaran }}</td>

<td>Status Bayar</td>

<td>: {{ $transaksi->status_pembayaran }}</td>

</tr>

@if($transaksi->tipe_transaksi=="Online")

<tr>

<td>Alamat</td>

<td colspan="3">

: {{ $transaksi->alamat }}

</td>

</tr>

@endif

</table>

<table>

<thead>

<tr>

<th width="5%">No</th>

<th width="30%">Barang</th>

<th width="20%">Kategori</th>

<th width="15%">Harga</th>

<th width="10%">Qty</th>

<th width="20%">Subtotal</th>

</tr>

</thead>

<tbody>

@foreach($transaksi->detailTransaksi as $item)

<tr>

<td class="text-center">

{{ $loop->iteration }}

</td>

<td>

{{ $item->barang->nama }}

</td>

<td>

{{ $item->barang->kategori }}

</td>

<td class="text-right">

Rp {{ number_format($item->harga,0,',','.') }}

</td>

<td class="text-center">

{{ $item->jumlah }}

</td>

<td class="text-right">

Rp {{ number_format($item->subtotal,0,',','.') }}

</td>

</tr>

@endforeach

</tbody>

</table>

<table class="total">

<tr>

<td width="60%">

<strong>Total Belanja</strong>

</td>

<td class="text-right">

<strong>

Rp {{ number_format($transaksi->total,0,',','.') }}

</strong>

</td>

</tr>

</table>

<div style="clear:both"></div>

@if($transaksi->catatan)

<br><br>

<strong>Catatan</strong>

<div style="border:1px solid #000;padding:10px;">

{{ $transaksi->catatan }}

</div>

@endif

<div class="footer">

Dicetak pada {{ now()->format('d-m-Y H:i') }}

</div>

</body>

</html>
