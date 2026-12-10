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

    {{-- GOOGLE FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- COFFEE SHOP UI --}}
    <link rel="stylesheet"
          href="{{ asset('css/ui-coffee.css') }}">

    <style>

        :root {
            --cream: #F1DAAE;
            --tan: #D9B9A0;
            --copper: #A05135;
            --espresso: #422718;
            --background: #FFFCF8;
        }

        body {
            margin: 0;
            background-color: #f4f5f7;
            font-family: 'Poppins', Arial, sans-serif;
        }

        /* ==========================
           NAVBAR
        ========================== */

        .navbar {
            min-height: 65px;
            background: var(--espresso) !important;
            padding: 8px 25px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white !important;
            font-size: 21px;
            font-weight: 700;
            text-decoration: none;
        }

        .navbar-logo {
            width: 45px;
            height: 45px;
            object-fit: contain;
            border-radius: 50%;
            background: var(--background);
            padding: 3px;
        }

        /* ==========================
           APP WRAPPER
        ========================== */

        .app-wrapper {
            display: flex;
            min-height: calc(100vh - 65px);
        }

        /* ==========================
           SIDEBAR
        ========================== */

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--background);
            border-right: 1px solid #eadbca;
            padding: 15px;
        }

        .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 15px 10px 25px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eadbca;
        }

        .sidebar-logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 50%;
            background: #fff8ed;
            padding: 5px;
            margin-bottom: 12px;
        }

        .sidebar-brand h5 {
            color: var(--espresso);
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-brand small {
            color: #98745c;
            font-size: 11px;
            margin-top: 5px;
        }

        .sidebar-title {
            font-size: 13px;
            font-weight: 700;
            color: #98745c;
            margin-bottom: 18px;
            padding-left: 5px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--espresso);
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background: #f1e4d4;
            color: var(--copper);
        }

        .sidebar .nav-link.active {
            background: var(--espresso);
            color: white;
        }

        .sidebar .nav-link i {
            font-size: 19px;
        }

        /* ==========================
           MAIN CONTENT
        ========================== */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px;
        }

        /* ==========================
           RESPONSIVE
        ========================== */

        @media (max-width: 768px) {

            .navbar {
                padding: 8px 12px;
            }

            .navbar-brand {
                font-size: 17px;
            }

            .navbar-logo {
                width: 38px;
                height: 38px;
            }

            .app-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eadbca;
                padding: 12px;
            }

            .sidebar-brand {
                padding: 10px;
                margin-bottom: 12px;
            }

            .sidebar-logo {
                width: 65px;
                height: 65px;
            }

            .sidebar-title {
                margin-bottom: 10px;
            }

            .sidebar .nav-link {
                padding: 10px 12px;
            }

            .main-content {
                padding: 15px 10px;
            }

        }

        /* ==========================
           PRINT
        ========================== */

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

<nav class="navbar navbar-dark px-4">

    <span class="navbar-brand mb-0">

        <img src="{{ asset('image/brand/logo-coffee.png') }}"
             alt="Logo Coffee Shop"
             class="navbar-logo">

        <span>Coffee Shop</span>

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


{{-- ==========================================
     APP WRAPPER
========================================== --}}

<div class="app-wrapper">

    @auth

        {{-- ==========================================
             SIDEBAR
        ========================================== --}}

        <aside class="sidebar">

            {{-- LOGO UTAMA --}}
            <div class="sidebar-brand">

                <img src="{{ asset('image/brand/logo-coffee.png') }}"
                     alt="Logo Coffee Shop"
                     class="sidebar-logo">

                <h5>Coffee Shop</h5>

                <small>Kelompok 4</small>

            </div>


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
                           class="nav-link {{ request()->routeIs('manajer.riwayat') ? 'active' : '' }}">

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