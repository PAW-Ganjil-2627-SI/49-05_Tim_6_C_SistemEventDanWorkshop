<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bento-theme.css') }}">
</head>
<body class="bento-body d-flex align-items-center justify-content-center p-3">

    <div class="bento-card text-center p-4 p-md-5" style="max-width: 500px; width: 100%;">
        <div class="bento-plus-circle mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <h1 class="display-4 fw-bold mb-1" style="color: var(--bento-red);">403</h1>
        <h2 class="h5 fw-bold mb-2">Akses Ditolak</h2>
        <p class="text-muted mb-4">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk halaman ini.' }}
        </p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('event.index') }}" class="btn btn-coral">Daftar Event</a>
            <a href="{{ route('speaker.index') }}" class="btn btn-soft">Daftar Pembicara</a>
            <a href="{{ route('tiket.daftar') }}" class="btn btn-soft">Daftar Tiket</a>
            <a href="{{ route('pendaftaran.daftar') }}" class="btn btn-soft">Biodata Peserta</a>
        </div>
    </div>

</body>
</html>
