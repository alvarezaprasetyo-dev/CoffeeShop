<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Coffee Shop')</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- BOOTSTRAP ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #f4f5f7;
            font-family: Arial, sans-serif;
        }

        .navbar {
            min-height: 60px;
        }

        .app-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            padding: 20px 15px;
        }

        .sidebar-title {
            font-size: 13px;
            font-weight: bold;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #343a40;
            padding: 12px 15px;
            margin-bottom: 6px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background: #f0e6dd;
            color: #6f4e37;
        }

        .sidebar .nav-link.active {
            background: #6f4e37;
            color: white;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 20px;
        }

        @media (max-width: 768px) {

            .app-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }

            .main-content {
                padding: 10px;
            }

        }

        @media print {

            .sidebar,
            .navbar,
            .no-print {
                display: none !important;
            }

            .main-content {
                padding: 0;
                width: 100%;
            }

        }

    </style>

    @stack('styles')

</head>

<body>

@php

    $user = auth()->user();

    $role = strtolower(trim($user->role ?? ''));

@endphp


{{-- ==========================================
     NAVBAR
========================================== --}}

<nav class="navbar navbar-dark bg-dark px-4">

    <span class="navbar-brand mb-0">

        <i class="bi bi-cup-hot-fill me-2"></i>

        Coffee Shop

    </span>

    @auth

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">

                {{ $user->nama ?? $user->name ?? ucfirst($role) }}

            </span>

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="m-0">

                @csrf

                <button type="submit"
                        class="btn btn-outline-light btn-sm">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </div>

    @endauth

</nav>


<div class="app-wrapper">

    @auth

        {{-- ==========================================
             SIDEBAR
        ========================================== --}}

        <aside class="sidebar">

            <div class="sidebar-title">

                MENU {{ strtoupper($role) }}

            </div>

            <nav class="nav flex-column">


                {{-- ==================================
                     MENU ADMIN
                ================================== --}}

                @if($role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-speedometer2"></i>

                        Dashboard

                    </a>


                    <a href="{{ route('admin.kategori.index') }}"
                       class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">

                        <i class="bi bi-grid"></i>

                        Kategori

                    </a>


                    <a href="{{ route('admin.produk.index') }}"
                       class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">

                        <i class="bi bi-box-seam"></i>

                        Produk

                    </a>


                    <a href="{{ route('admin.meja.index') }}"
                       class="nav-link {{ request()->routeIs('admin.meja.*') ? 'active' : '' }}">

                        <i class="bi bi-qr-code"></i>

                        Meja

                    </a>


                {{-- ==================================
                     MENU KASIR
                ================================== --}}

                @elseif($role === 'kasir')

                    <a href="{{ route('kasir.dashboard') }}"
                       class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-speedometer2"></i>

                        Dashboard

                    </a>


                    <a href="{{ route('kasir.pesanan.index') }}"
                       class="nav-link {{ request()->routeIs('kasir.pesanan.*') ? 'active' : '' }}">

                        <i class="bi bi-cart-check"></i>

                        Kelola Pesanan

                    </a>


                    @if(\Illuminate\Support\Facades\Route::has('kasir.riwayat'))

                        <a href="{{ route('kasir.riwayat') }}"
                           class="nav-link {{ request()->routeIs('kasir.riwayat') ? 'active' : '' }}">

                            <i class="bi bi-clock-history"></i>

                            Riwayat Transaksi

                        </a>

                    @endif


                {{-- ==================================
                     MENU MANAJER
                ================================== --}}

                @elseif($role === 'manajer')

                    <a href="{{ route('manajer.dashboard') }}"
                       class="nav-link {{ request()->routeIs('manajer.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-speedometer2"></i>

                        Dashboard

                    </a>


                    @if(\Illuminate\Support\Facades\Route::has('manajer.laporan'))

                        <a href="{{ route('manajer.laporan') }}"
                           class="nav-link {{ request()->routeIs('manajer.laporan*') ? 'active' : '' }}">

                            <i class="bi bi-file-earmark-bar-graph"></i>

                            Laporan Penjualan

                        </a>

                    @endif


                    @if(\Illuminate\Support\Facades\Route::has('manajer.prediksi'))

                        <a href="{{ route('manajer.prediksi') }}"
                           class="nav-link {{ request()->routeIs('manajer.prediksi*') ? 'active' : '' }}">

                            <i class="bi bi-graph-up-arrow"></i>

                            Prediksi Penjualan

                        </a>

                    @endif


                    @if(\Illuminate\Support\Facades\Route::has('manajer.riwayat'))

                        <a href="{{ route('manajer.riwayat') }}"
                           class="nav-link {{ request()->routeIs('manajer.riwayat*') ? 'active' : '' }}">

                            <i class="bi bi-clock-history"></i>

                            Riwayat Transaksi

                        </a>

                    @endif


                    @if(\Illuminate\Support\Facades\Route::has('manajer.stok'))

                        <a href="{{ route('manajer.stok') }}"
                           class="nav-link {{ request()->routeIs('manajer.stok*') ? 'active' : '' }}">

                            <i class="bi bi-box-seam"></i>

                            Monitoring Stok

                        </a>

                    @endif

                @endif

            </nav>

        </aside>

    @endauth


    {{-- ==========================================
         KONTEN HALAMAN
    ========================================== --}}

    <main class="main-content">

        @yield('content')

    </main>

</div>


{{-- BOOTSTRAP JAVASCRIPT --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

@stack('scripts')

</body>
</html>