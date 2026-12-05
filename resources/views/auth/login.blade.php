<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SipenCamp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('hopewell/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>

<body class="min-vh-100 d-flex align-items-center justify-content-center p-3">

    <!-- Kartu Form Login -->
    <div class="card border rounded-4 p-4 p-md-5 bg-white w-100 shadow-sm"
        style="max-width: 440px; border-color: #e5e7eb !important;">

        <!-- Header Form -->
        <div class="text-center mb-4">
            <span class="d-inline-block px-3 py-1 rounded-2 fw-semibold mb-3"
                style="background-color: #dcfce7; color: #166534; font-size: 0.85rem;">
                Masuk
            </span>
            <h2 class="fw-bold text-dark mb-2" style="font-size: 1.75rem;">Selamat datang</h2>
        </div>

        <!-- Pesan Error Validasi -->
        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <!-- Input Email / Username -->
            <div class="input-group mb-3 border rounded-3 overflow-hidden bg-white">
                <span class="input-group-text bg-white border-0 text-muted ps-3">
                    <i class="bi bi-person"></i>
                </span>
                <input type="text" name="login" value="{{ old('login') }}"
                    class="form-control border-0 py-3 shadow-none" placeholder="Email/Username" required autofocus
                    style="font-size: 0.9rem;">
            </div>

            <!-- Input Password -->
            <div class="input-group mb-2 border rounded-3 overflow-hidden bg-white">
                <span class="input-group-text bg-white border-0 text-muted ps-3">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" class="form-control border-0 py-3 shadow-none"
                    placeholder="Password" required style="font-size: 0.9rem;">
            </div>

            <div class="mb-4">
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SipenCamp,%20saya%20lupa%20password%20akun%20saya."
                    target="_blank" class="text-muted text-decoration-none" style="font-size: 0.8rem;">
                    Lupa password?
                </a>
            </div>

            <!-- Tombol Submit -->
            <button type="submit"
                class="btn w-100 py-3 rounded-3 fw-bold text-dark border-0 d-flex justify-content-center align-items-center gap-2"
                style="background-color: #65f068; font-size: 0.92rem;">
                Masuk <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <!-- Link ke Registrasi -->
        <div class="text-center mt-4 pt-2" style="font-size: 0.84rem;">
            <span class="text-muted">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none ms-1">Ayo daftar jadi
                member!</a>
        </div>

        <!-- Kembali ke Beranda -->
        <div class="text-center mt-3">
            <a href="{{ route('katalog.index') }}" class="text-muted text-decoration-none" style="font-size: 0.78rem;">
                &larr; Kembali ke Beranda
            </a>
        </div>

    </div>

</body>

</html>