<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

<table>

    <tr>
        <td colspan="7">
            LAPORAN DATA BARANG
        </td>
    </tr>

    <tr>
        <td colspan="7">
            Tanggal Export : {{ date('d-m-Y') }}
        </td>
    </tr>

    {{-- Baris kosong --}}
    <tr></tr>

    {{-- Header --}}
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Deskripsi</th>
    </tr>

    {{-- Data --}}
    @foreach($barang as $index => $item)

    <tr>

        <td>{{ $index + 1 }}</td>

        <td>{{ $item->nama }}</td>

        <td>{{ $item->kategori }}</td>

        <td>{{ $item->harga_beli }}</td>

        <td>{{ $item->harga_jual }}</td>

        <td>{{ $item->stok }}</td>

        <td>{{ $item->deskripsi }}</td>

    </tr>

    @endforeach

</table>

</body>

</html>
