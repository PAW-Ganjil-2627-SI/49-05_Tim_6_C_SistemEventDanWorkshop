<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Event &amp; Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bento-theme.css') }}">
</head>
<body class="bento-body d-flex align-items-center justify-content-center p-3">

    <div class="container" style="max-width: 860px;">
        <div class="row g-3 align-items-stretch">
            <div class="col-md-5 d-flex">
                <div class="bento-red-card w-100 d-flex flex-column justify-content-between p-4">
                    <div>
                        <span class="bento-pill-white mb-4">Sistem Event &amp; Workshop</span>
                        <h1 class="h3 fw-bold mb-2">Kelola Event, Pembicara, dan Tiket</h1>
                        <p class="small opacity-75 mb-0">
                            Masuk menggunakan akun Anda untuk mengakses fitur manajemen sesuai peran.
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                        <div class="small opacity-75 mb-2">Lihat Halaman Publik:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('event.index') }}" class="bento-pill-white text-decoration-none">Event</a>
                            <a href="{{ route('speaker.index') }}" class="bento-pill-white text-decoration-none">Speaker</a>
                            <a href="{{ route('tiket.daftar') }}" class="bento-pill-white text-decoration-none">Tiket</a>
                            <a href="{{ route('pendaftaran.daftar') }}" class="bento-pill-white text-decoration-none">Peserta</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7 d-flex">
                <div class="bento-card w-100 p-4 p-md-5">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="bento-badge-solid-coral"><i class="bi bi-shield-lock"></i></span>
                        <h2 class="h4 fw-bold mb-0">Login Akun</h2>
                    </div>
                    <p class="text-muted small mb-4">Masukkan username dan password Anda untuk melanjutkan.</p>

                    @if ($errors->any())
                        <div class="alert bento-alert-danger">{{ $errors->first() }}</div>
                    @endif

                    @if (session('success'))
                        <div class="alert bento-alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('login.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control bento-form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" class="form-control bento-form-control" id="password" name="password" required>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                            <label class="form-check-label text-muted small" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-coral w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
