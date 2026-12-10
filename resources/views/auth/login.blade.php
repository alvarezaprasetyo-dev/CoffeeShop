<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Coffee Shop</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- BOOTSTRAP ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- GOOGLE FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- COFFEE SHOP UI --}}
    <link rel="stylesheet"
          href="{{ asset('css/ui-coffee.css?v=3') }}">
</head>

<body class="login-page">

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">

    <div class="card login-card">

        {{-- BAGIAN BRAND / LOGO --}}
        <div class="login-brand">

            <div class="brand-icon">
                <img src="{{ asset('image/brand/logo-coffee.png') }}"
                     alt="Logo Coffee Shop">
            </div>

            <h3>Coffee Shop</h3>

            <p>Selamat datang kembali!</p>

            <p>Silakan login untuk mengakses sistem.</p>

        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form action="{{ url('/login') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label for="email" class="form-label">
                    <i class="bi bi-envelope me-1"></i>
                    Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email Anda"
                       value="{{ old('email') }}"
                       required>

            </div>

            <div class="mb-4">

                <label for="password" class="form-label">
                    <i class="bi bi-lock me-1"></i>
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password Anda"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary btn-lg w-100">

                <i class="bi bi-box-arrow-in-right me-2"></i>
                Masuk ke Sistem

            </button>

        </form>

        {{-- FOOTER --}}
        <hr class="my-4">

        <div class="text-center small text-muted">
            <i class="bi bi-shield-check me-1"></i>
            Coffee Shop Kelompok 4
        </div>

        <div class="text-center small text-muted mt-2">
            &copy; 2026 Coffee Shop
        </div>

    </div>

</div>

</body>
</html>