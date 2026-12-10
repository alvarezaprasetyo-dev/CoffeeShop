<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- BOOTSTRAP ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">
    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    {{-- COFFEE SHOP UI --}}
    <link rel="stylesheet"
        href="/css/ui-coffee.css?v=2">
</head>
<body class="customer-page">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-body p-4 text-center">

            <h2 class="text-success mb-3">Pesanan Berhasil Dibuat!</h2>

            <p>Terima kasih, {{ $pesanan->nama_pelanggan }}.</p>
            <p>Pesanan kamu berhasil disimpan.</p>

            <hr>

            <div class="text-start">

                <p><strong>Kode Pesanan:</strong> {{ $pesanan->kode_pesanan }}</p>

                <p><strong>Nomor Meja:</strong> {{ $pesanan->meja->nomor_meja }}</p>

                <p><strong>Status Pesanan:</strong> {{ $pesanan->status }}</p>

                <p><strong>Status Pembayaran:</strong> {{ $pesanan->pembayaran->status }}</p>

                <hr>

                <h5>Detail Pesanan</h5>

                @foreach($pesanan->detailPesanans as $detail)
                    <div class="d-flex justify-content-between mb-2">
                        <span>
                            {{ $detail->produk->nama }}
                            ({{ $detail->jumlah }}x)
                        </span>

                        <span>
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach

                <hr>

                <h5 class="text-end">
                    Total: Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                </h5>

            </div>

            @if($pesanan->pembayaran->status === 'paid')

                <div class="alert alert-success mt-3">
                    Pembayaran sudah berhasil dilakukan.
                </div>

            @else

                @if(session('error'))
                    <div class="alert alert-danger mt-3">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="alert alert-warning mt-3">
                    Pembayaran belum dilakukan.
                    Silakan lanjutkan ke tahap pembayaran.
                </div>

                <form action="{{ route('pelanggan.pembayaran.pay', $pesanan->kode_pesanan) }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Bayar Sekarang
                    </button>
                </form>

            @endif

        </div>
    </div>
</div>

</body>
</html>