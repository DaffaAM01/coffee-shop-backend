<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

<table>

    <!-- Judul -->
    <tr>
        <td colspan="9">TOKO ABC</td>
    </tr>

    <tr>
        <td colspan="9">LAPORAN TRANSAKSI</td>
    </tr>

    <tr></tr>

    <!-- Header -->
    <tr>

    <th>No</th>
    <th>Kode Transaksi</th>
    <th>Nama Pelanggan</th>
    <th>Tanggal</th>
    <th>Jenis Transaksi</th>
    <th>Metode Pembayaran</th>
    <th>Status Pembayaran</th>
    <th>Status Pesanan</th>
    <th>Total</th>
</tr>

    <!-- Data -->
    @foreach($transaksi as $index => $item)

   <tr>

    <td>{{ $index + 1 }}</td>

    <td>{{ $item->kode_transaksi }}</td>

    <td>{{ $item->nama_pelanggan }}</td>

    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>

    <td>{{ $item->tipe_transaksi }}</td>

    <td>{{ $item->metode_pembayaran }}</td>

    <td>{{ $item->status_pembayaran }}</td>

    <td>{{ $item->status_pesanan }}</td>

    <td>{{ $item->total }}</td>

</tr>

    @endforeach

</table>

</body>

</html>
