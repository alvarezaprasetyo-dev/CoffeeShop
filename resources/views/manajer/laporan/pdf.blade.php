<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Penjualan Coffee Shop</title>

    <style>

        @page {
            margin: 20px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333333;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #6f4e37;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 23px;
            color: #6f4e37;
            margin: 0;
        }

        .header h2 {
            font-size: 15px;
            margin: 5px 0;
        }

        .header p {
            margin: 4px 0;
        }

        .info {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 5px;
        }

        th {
            background-color: #6f4e37;
            color: white;
            text-align: center;
        }

        .summary {
            margin-bottom: 10px;
        }

        .summary td {
            background-color: #f5f0e9;
            padding: 8px;
            text-align: center;
        }

        .summary strong {
            font-size: 14px;
            color: #6f4e37;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total {
            background-color: #e8ddd2;
            font-weight: bold;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        h3 {
            font-size: 12px;
            margin-top: 8px;
            margin-bottom: 6px;
        }

        .signature {
            margin-top: 12px;
            text-align: right;
            page-break-inside: avoid;
            line-height: 1.5;
        }

        .signature-space {
            height: 30px;
        }

        .footer {
            margin-top: 8px;
            padding-top: 5px;
            border-top: 1px solid #cccccc;
            font-size: 8px;
            color: #666666;
        }

    </style>

</head>

<body>

    {{-- HEADER LAPORAN --}}

    <div class="header">

        <h1>COFFEE SHOP</h1>

        <h2>LAPORAN PENJUALAN</h2>

        <p>
            Sistem Informasi Penjualan dan Prediksi Toko Kopi
        </p>

    </div>


    {{-- INFORMASI LAPORAN --}}

    <div class="info">

        <strong>Periode Laporan:</strong>

        @if($tanggalAwal && $tanggalAkhir)

            {{ $tanggalAwal->format('d/m/Y') }}

            sampai

            {{ $tanggalAkhir->format('d/m/Y') }}

        @else

            Semua Transaksi

        @endif

        <br>

        <strong>Tanggal Cetak:</strong>

        {{ now()->format('d/m/Y H:i') }}

        <br>

        <strong>Dicetak Oleh:</strong>

        {{ auth()->user()->nama
            ?? auth()->user()->name
            ?? 'Manajer' }}

        <br>

        <strong>Keterangan:</strong>

        Data transaksi simulasi Midtrans Sandbox.

    </div>


    {{-- RINGKASAN LAPORAN --}}

    <table class="summary">

        <tr>

            <td>
                Total Pendapatan
                <br>
                <strong>
                    Rp {{ number_format(
                        $totalPendapatan, 0, ',', '.'
                    ) }}
                </strong>
            </td>

            <td>
                Total Transaksi
                <br>
                <strong>{{ $totalTransaksi }}</strong>
            </td>

            <td>
                Produk Terjual
                <br>
                <strong>{{ $totalProdukTerjual }}</strong>
            </td>

            <td>
                Diproses
                <br>
                <strong>{{ $totalDiproses }}</strong>
            </td>

            <td>
                Selesai
                <br>
                <strong>{{ $totalSelesai }}</strong>
            </td>

        </tr>

    </table>


    {{-- TABEL TRANSAKSI --}}

    <h3>Detail Transaksi Penjualan</h3>

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Meja</th>
                <th>Jumlah Produk</th>
                <th>Metode</th>
                <th>Total Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Waktu Bayar</th>
            </tr>

        </thead>

        <tbody>

            @forelse($pesanans as $pesanan)

                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $pesanan->kode_pesanan }}

                    </td>

                    <td>

                        {{ $pesanan->nama_pelanggan }}

                    </td>

                    <td class="text-center">

                        {{ $pesanan->meja->nomor_meja ?? '-' }}

                    </td>

                    <td class="text-center">

                        {{ $pesanan->detailPesanans->sum('jumlah') }}

                    </td>

                    <td class="text-center">

                        {{ strtoupper(
                            $pesanan->pembayaran->metode ?? '-'
                        ) }}

                    </td>

                    <td class="text-right">

                        Rp {{ number_format(
                            $pesanan->pembayaran->jumlah ?? 0,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>

                    <td class="text-center">

                        {{ ucfirst($pesanan->status) }}

                    </td>

                    <td class="text-center">

                        {{ $pesanan->pembayaran->waktu_bayar
                            ? \Carbon\Carbon::parse(
                                $pesanan->pembayaran->waktu_bayar
                            )->format('d/m/Y H:i')
                            : '-' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center">

                        Tidak ada transaksi pada periode ini.

                    </td>

                </tr>

            @endforelse


            {{-- TOTAL PENDAPATAN --}}

            <tr class="total">

                <td colspan="6" class="text-right">

                    TOTAL PENDAPATAN

                </td>

                <td colspan="3">

                    Rp {{ number_format(
                        $totalPendapatan,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        </tbody>

    </table>


    {{-- TANDA TANGAN MANAJER --}}

    <div class="signature">

        {{ now()->format('d/m/Y') }}

        <br>

        Manajer Coffee Shop

        <div class="signature-space"></div>

        <strong>

            {{ auth()->user()->nama
                ?? auth()->user()->name
                ?? 'Manajer' }}

        </strong>

    </div>


    {{-- FOOTER LAPORAN --}}

    <div class="footer">

        Laporan ini dihasilkan secara otomatis oleh
        Sistem Informasi Penjualan Coffee Shop.

    </div>

</body>

</html>