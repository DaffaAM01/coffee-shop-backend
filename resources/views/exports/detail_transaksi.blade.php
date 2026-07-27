<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>

<table>

<tr>
    <td colspan="5"><strong>TOKO ABC</strong></td>
</tr>

<tr>
    <td colspan="5"><strong>DETAIL TRANSAKSI</strong></td>
</tr>

<tr></tr>

<tr>
    <td><strong>Kode</strong></td>
    <td>{{ $transaksi->kode_transaksi }}</td>
</tr>

<tr>
    <td><strong>Pelanggan</strong></td>
    <td>{{ $transaksi->nama_pelanggan }}</td>
</tr>

<tr>
    <td><strong>Tanggal</strong></td>
    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}</td>
</tr>

<tr>
    <td><strong>Jenis</strong></td>
    <td>{{ $transaksi->tipe_transaksi }}</td>
</tr>

<tr>
    <td><strong>Metode</strong></td>
    <td>{{ $transaksi->metode_pembayaran }}</td>
</tr>

<tr>
    <td><strong>Status</strong></td>
    <td>{{ $transaksi->status_pembayaran }}</td>
</tr>

@if($transaksi->tipe_transaksi=="Online")
<tr>
    <td><strong>Alamat</strong></td>
    <td>{{ $transaksi->alamat }}</td>
</tr>
@endif

<tr></tr>

<tr>
    <th>No</th>
    <th>Barang</th>
     <th>Kategori</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>

@foreach($detail as $item)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $item->barang->nama }}</td>

     <td>{{ $item->barang->kategori }}</td>

    <td>{{ $item->harga }}</td>

    <td>{{ $item->jumlah }}</td>

    <td>{{ $item->subtotal }}</td>

</tr>

@endforeach

<tr></tr>



</table>

</body>
</html>
