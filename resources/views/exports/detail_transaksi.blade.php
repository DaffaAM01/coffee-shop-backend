<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

<table>

    {{-- ========================================================= --}}
    {{-- JUDUL --}}
    {{-- ========================================================= --}}

    <tr>
        <td colspan="6">TOKO ABC</td>
    </tr>

    <tr>
        <td colspan="6">LAPORAN TRANSAKSI</td>
    </tr>

    <tr>
        <td colspan="6">
            Tanggal Cetak :
            {{ now()->format('d-m-Y H:i') }}
        </td>
    </tr>

    <tr></tr>

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <tr>

        <th>No</th>

        <th>Kode Transaksi</th>

        <th>Nama Pelanggan</th>

        <th>Tanggal</th>

        <th>Total</th>

        <th>Status</th>

    </tr>

    {{-- ========================================================= --}}
    {{-- DATA --}}
    {{-- ========================================================= --}}

    @forelse($transaksi as $item)

    <tr>

        <td>
            {{ $loop->iteration }}
        </td>

        <td>
            {{ $item->kode_transaksi }}
        </td>

        <td>
            {{ $item->nama_pelanggan }}
        </td>

        <td>
            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
        </td>

        <td>
            {{ $item->total }}
        </td>

        <td>
            {{ $item->status_pembayaran }}
        </td>

    </tr>

    @empty

    <tr>

        <td colspan="6">
            Tidak ada data transaksi
        </td>

    </tr>

    @endforelse

</table>

</body>

</html>
