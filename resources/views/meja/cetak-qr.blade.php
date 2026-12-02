<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak QR Code Meja</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f0e9;
            text-align: center;
            padding: 30px;
        }

        .card-qr {
            width: 320px;
            max-width: 90%;
            margin: auto;
            padding: 25px;
            background: white;
            border: 3px solid #6f4e37;
            border-radius: 15px;
            box-sizing: border-box;
        }

        h1 {
            color: #6f4e37;
        }

        .nomor-meja {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0;
        }

        .qr-code {
            margin: 25px 0;
        }

        .qr-code svg {
            max-width: 100%;
            height: auto;
        }

        .btn-cetak {
            margin-top: 25px;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            background: #6f4e37;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        @media print {
            .btn-cetak {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div class="card-qr">

        <h1>COFFEE SHOP</h1>

        <div class="nomor-meja">
            MEJA {{ $meja->nomor_meja }}
        </div>

        <p>Scan QR Code untuk memesan</p>

        <div class="qr-code">
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(220)
                ->margin(4)
                ->generate($urlPelanggan) !!}
        </div>

        <p>Pilih Menu • Pesan • Bayar</p>

        <p>Terima kasih atas kunjungan Anda!</p>

    </div>

    <button class="btn-cetak" onclick="window.print()">
        Cetak QR Code
    </button>

</body>
</html>