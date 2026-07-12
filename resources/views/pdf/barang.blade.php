<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{

font-family: DejaVu Sans;

font-size:12px;

}

.header{

text-align:center;

margin-bottom:20px;

}

.logo{

width:80px;

margin-bottom:10px;

}

h1{

margin:0;

font-size:26px;

}

h3{

margin:5px;

color:#D97706;

}

.info{

font-size:13px;

color:#555;

}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

th{

background:#D97706;

color:white;

padding:10px;

border:1px solid #ddd;

}

td{

padding:8px;

border:1px solid #ddd;

}

tr:nth-child(even){

background:#f8f8f8;

}

.footer{

margin-top:30px;

font-size:12px;

text-align:right;

}

</style>

</head>

<body>

<div class="header">

<img
src="{{ public_path('logo.png') }}"
class="logo">

<h1>SISTEM BELANJA ONLINE</h1>

<h3>Laporan Data Barang</h3>

<div class="info">

Tanggal Cetak :

{{ now()->format('d F Y') }}

</div>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Nama Barang</th>

<th>Kategori</th>

<th>Harga Beli</th>

<th>Harga Jual</th>

<th>Stok</th>

</tr>

</thead>

<tbody>

@foreach($barang as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->kategori->nama ?? '-' }}</td>

<td>

Rp {{ number_format($item->harga_beli) }}

</td>

<td>

Rp {{ number_format($item->harga_jual) }}

</td>

<td>

{{ $item->stok }}

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="footer">

Jumlah Barang :

<b>

{{ $barang->count() }}

</b>

<br>

Total Stok :

<b>

{{ $barang->sum('stok') }}

</b>

</div>

</body>

</html>
