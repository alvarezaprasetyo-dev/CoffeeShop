@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}

    <div class="mb-4">
        <h2 class="fw-bold">Prediksi Penjualan</h2>

        <p class="text-muted">
            Analisis prediksi pendapatan Coffee Shop menggunakan
            metode Single Moving Average (SMA).
        </p>
    </div>


    {{-- PENJELASAN METODE --}}

    <div class="alert alert-info">

        <h5>Single Moving Average (SMA)</h5>

        <p>
            Single Moving Average merupakan metode prediksi
            dengan menghitung rata-rata pendapatan dari
            beberapa periode sebelumnya.
        </p>

        <strong>Rumus:</strong>

        <p class="mb-0">
            SMA = Jumlah pendapatan n periode / n
        </p>

    </div>


    {{-- FILTER PREDIKSI --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header text-white"
             style="background-color: #6f4e37;">

            <h5 class="mb-0">
                Pengaturan Prediksi
            </h5>

        </div>

        <div class="card-body">

            @if($errors->any())

                <div class="alert alert-danger">

                    @foreach($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif

            <form method="GET"
                  action="{{ route('manajer.prediksi') }}">

                <div class="row align-items-end">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Bulan Awal
                        </label>

                        <input type="month"
                               name="bulan_awal"
                               class="form-control"
                               value="{{ old('bulan_awal', $bulanAwal) }}"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Bulan Akhir
                        </label>

                        <input type="month"
                               name="bulan_akhir"
                               class="form-control"
                               value="{{ old('bulan_akhir', $bulanAkhir) }}"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Periode Moving Average
                        </label>

                        <select name="periode"
                                class="form-select">

                            @for($i = 2; $i <= 12; $i++)

                                <option value="{{ $i }}"
                                    {{ (int) old('periode', $periode) === $i ? 'selected' : '' }}>

                                    {{ $i }} Bulan

                                </option>

                            @endfor

                        </select>

                    </div>

                    <div class="col-md-3 mb-3">

                        <button type="submit"
                                class="btn text-white"
                                style="background-color: #6f4e37;">

                            Hitung Prediksi

                        </button>

                        <a href="{{ route('manajer.prediksi') }}"
                           class="btn btn-outline-secondary">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- INFORMASI DATA --}}

    <div class="alert alert-secondary">

        Data prediksi dapat mencakup transaksi historis
        simulasi dan transaksi pengujian Midtrans Sandbox.

    </div>


    {{-- PERINGATAN DATA TIDAK CUKUP --}}

    @if(!$dataCukup)

        <div class="alert alert-warning">

            Data historis belum mencukupi untuk
            melakukan prediksi dengan periode SMA
            yang dipilih, atau belum terdapat
            pembayaran berhasil.

            Silakan pilih periode data yang lebih panjang.

        </div>

    @endif


    {{-- RINGKASAN PREDIKSI --}}

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Transaksi Historis</h6>

                    <h2>{{ $totalTransaksi }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Jumlah Periode Historis</h6>

                    <h2>
                        {{ count($dataHistoris) }} Bulan
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Metode Prediksi</h6>

                    <h3>
                        SMA {{ $periode }} Bulan
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- HASIL PREDIKSI BULAN BERIKUTNYA --}}

    @if($dataCukup)

        <div class="card bg-success text-white shadow-sm mb-4">

            <div class="card-body text-center py-4">

                <h5>
                    Prediksi Pendapatan {{ $bulanPrediksi }}
                </h5>

                <h1 class="fw-bold">

                    Rp {{ number_format(
                        $prediksiBerikutnya,
                        0,
                        ',',
                        '.'
                    ) }}

                </h1>

                <p class="mb-0">

                    Berdasarkan rata-rata pendapatan
                    {{ $periode }} bulan terakhir
                    pada periode historis terpilih.

                </p>

            </div>

        </div>

    @endif


    {{-- UKURAN GALAT --}}

    <h4 class="fw-bold mb-3">
        Evaluasi Kesalahan Prediksi
    </h4>

    <div class="row mb-4">

        {{-- MAE --}}

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Mean Absolute Error (MAE)</h6>

                    <h4 class="text-primary">

                        @if($mae !== null)

                            Rp {{ number_format(
                                $mae, 2, ',', '.'
                            ) }}

                        @else

                            -

                        @endif

                    </h4>

                    <small class="text-muted">

                        Rata-rata kesalahan absolut
                        hasil prediksi.

                    </small>

                </div>

            </div>

        </div>


        {{-- MSE --}}

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Mean Squared Error (MSE)</h6>

                    <h4 class="text-danger">

                        @if($mse !== null)

                            {{ number_format(
                                $mse, 2, ',', '.'
                            ) }} Rp²

                        @else

                            -

                        @endif

                    </h4>

                    <small class="text-muted">

                        Rata-rata kuadrat kesalahan
                        hasil prediksi.

                    </small>

                </div>

            </div>

        </div>


        {{-- MAPE --}}

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>
                        Mean Absolute Percentage Error
                        (MAPE)
                    </h6>

                    <h4 class="text-success">

                        @if($mape !== null)

                            {{ number_format(
                                $mape, 2, ',', '.'
                            ) }}%

                        @else

                            -

                        @endif

                    </h4>

                    <small class="text-muted">

                        Rata-rata persentase
                        kesalahan prediksi.

                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- INFORMASI EVALUASI --}}

    @if($jumlahEvaluasi > 0)

        <div class="alert alert-light border">

            Jumlah periode evaluasi MAE dan MSE:
            <strong>{{ $jumlahEvaluasi }}</strong>.

            <br>

            Jumlah periode evaluasi MAPE:
            <strong>{{ $jumlahMAPE }}</strong>.

            <br>

            Periode dengan nilai aktual nol tidak
            digunakan dalam perhitungan MAPE.

        </div>

    @else

        <div class="alert alert-warning">

            Belum tersedia periode yang cukup
            untuk mengevaluasi kesalahan prediksi.

        </div>

    @endif


    {{-- GRAFIK AKTUAL DAN PREDIKSI --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">

                Grafik Aktual dan Prediksi Penjualan

            </h5>

        </div>

        <div class="card-body">

            <div style="height: 380px;">

                <canvas id="grafikPrediksi"></canvas>

            </div>

        </div>

    </div>


    {{-- TABEL PERHITUNGAN SMA --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">

                Tabel Perhitungan Single Moving Average

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered
                              table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Periode</th>

                            <th>Penjualan Aktual</th>

                            <th>Prediksi SMA</th>

                            <th>Error</th>

                            <th>Absolute Error</th>

                            <th>Squared Error</th>

                            <th>Percentage Error</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($hasilPrediksi as $data)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $data['bulan'] }}
                                </td>

                                <td>

                                    Rp {{ number_format(
                                        $data['aktual'],
                                        2, ',', '.'
                                    ) }}

                                </td>

                                <td>

                                    @if($data['prediksi'] !== null)

                                        Rp {{ number_format(
                                            $data['prediksi'],
                                            2, ',', '.'
                                        ) }}

                                    @else

                                        -

                                    @endif

                                </td>

                                <td>

                                    {{ $data['error'] !== null
                                        ? number_format(
                                            $data['error'],
                                            2, ',', '.'
                                        )
                                        : '-' }}

                                </td>

                                <td>

                                    {{ $data['absolute_error'] !== null
                                        ? number_format(
                                            $data['absolute_error'],
                                            2, ',', '.'
                                        )
                                        : '-' }}

                                </td>

                                <td>

                                    {{ $data['squared_error'] !== null
                                        ? number_format(
                                            $data['squared_error'],
                                            2, ',', '.'
                                        )
                                        : '-' }}

                                </td>

                                <td>

                                    {{ $data['percentage_error'] !== null
                                        ? number_format(
                                            $data['percentage_error'],
                                            2, ',', '.'
                                        ) . '%'
                                        : '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center">

                                    Belum ada data historis.

                                </td>

                            </tr>

                        @endforelse


                        @if($dataCukup)

                            <tr class="table-success fw-bold">

                                <td>
                                    {{ count($hasilPrediksi) + 1 }}
                                </td>

                                <td>
                                    {{ $bulanPrediksi }}
                                </td>

                                <td>-</td>

                                <td>

                                    Rp {{ number_format(
                                        $prediksiBerikutnya,
                                        2, ',', '.'
                                    ) }}

                                </td>

                                <td colspan="4"
                                    class="text-center">

                                    Prediksi Periode Berikutnya

                                </td>

                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- KESIMPULAN --}}

    @if($dataCukup)

        <div class="card shadow-sm mb-4">

            <div class="card-header">

                <h5 class="mb-0">

                    Kesimpulan Prediksi

                </h5>

            </div>

            <div class="card-body">

                <p>

                    Berdasarkan metode Single Moving Average
                    dengan periode {{ $periode }} bulan,
                    perkiraan pendapatan Coffee Shop pada
                    {{ $bulanPrediksi }} adalah sebesar

                    <strong>

                        Rp {{ number_format(
                            $prediksiBerikutnya,
                            0, ',', '.'
                        ) }}.

                    </strong>

                </p>

                <p class="mb-0 text-muted">

                    Hasil prediksi merupakan estimasi
                    berdasarkan data historis dan bukan
                    jaminan pendapatan aktual di masa depan.

                </p>

            </div>

        </div>

    @endif

</div>


{{-- CHART JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>

    const grafikPrediksi =
        document.getElementById('grafikPrediksi');

    if (grafikPrediksi) {

        new Chart(grafikPrediksi, {

            type: 'line',

            data: {

                labels: @json($labelGrafik),

                datasets: [

                    {

                        label: 'Penjualan Aktual',

                        data: @json($dataAktual),

                        borderColor: '#6f4e37',

                        backgroundColor: '#6f4e37',

                        borderWidth: 3,

                        pointRadius: 5,

                        tension: 0.3,

                        fill: false

                    },

                    {

                        label: 'Prediksi SMA',

                        data: @json($dataPrediksi),

                        borderColor: '#198754',

                        backgroundColor: '#198754',

                        borderWidth: 3,

                        borderDash: [6, 4],

                        pointRadius: 5,

                        tension: 0.3,

                        fill: false

                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    mode: 'index',

                    intersect: false

                },

                plugins: {

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                return context.dataset.label +
                                    ': Rp ' +
                                    context.parsed.y
                                    .toLocaleString('id-ID');

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {

                                return 'Rp ' +
                                    value.toLocaleString('id-ID');

                            }

                        }

                    }

                }

            }

        });

    }

</script>

@endsection