<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Event &amp; Workshop - Edit Master Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('event.index') }}">
                Sistem Event &amp; Workshop
            </a>

            <div class="navbar-nav ms-auto flex-row gap-3">
                <a class="nav-link" href="{{ route('event.index') }}">Daftar Event</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h3 class="text-primary fw-bold mb-4">Formulir Edit Master Event</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data yang diisi:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('event.update', $event->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="judul_event" class="form-label fw-semibold">Judul Event</label>
                        <input
                            type="text"
                            class="form-control"
                            id="judul_event"
                            name="judul_event"
                            value="{{ old('judul_event', $event->judul_event) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Event</label>
                        <textarea
                            class="form-control"
                            id="deskripsi"
                            name="deskripsi"
                            rows="3"
                            required
                        >{{ old('deskripsi', $event->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label fw-semibold">Kategori Event</label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach (['Pengembangan Diri', 'Bisnis', 'Teknologi', 'Desain', 'Lainnya'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori', $event->kategori) == $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="silabus" class="form-label fw-semibold">Silabus Materi</label>
                        <textarea
                            class="form-control"
                            id="silabus"
                            name="silabus"
                            rows="3"
                            required
                        >{{ old('silabus', $event->silabus) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="durasi_sesi" class="form-label fw-semibold">Durasi Sesi (Menit)</label>
                        <input
                            type="number"
                            class="form-control"
                            id="durasi_sesi"
                            name="durasi_sesi"
                            value="{{ old('durasi_sesi', $event->durasi_sesi) }}"
                            min="1"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    <a href="{{ route('event.index') }}" class="btn btn-secondary">Batal</a>
                </form>

            </div>
        </div>
    </div>

</body>
</html>
