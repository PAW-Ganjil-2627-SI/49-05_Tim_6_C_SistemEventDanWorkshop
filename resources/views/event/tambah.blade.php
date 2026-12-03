@extends('layouts.app')

@section('title', 'Tambah Master Event - Sistem Event & Workshop')
@section('page-title', 'Tambah Master Event')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Panduan Input</span>
        <div class="fw-semibold mb-1">Detail Event Baru</div>
        <div class="small opacity-75">Lengkapi judul, kategori, silabus, dan estimasi durasi sesi dalam menit.</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Formulir Tambah Master Event</h2>
                <div class="text-muted small">Tambahkan event atau workshop baru ke daftar master.</div>
            </div>
            <a href="{{ route('event.index') }}" class="btn btn-soft">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert bento-alert-danger">
                <strong>Periksa kembali data yang diisi:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('event.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="judul_event" class="form-label fw-semibold">Judul Event</label>
                    <input
                        type="text"
                        class="form-control bento-form-control"
                        id="judul_event"
                        name="judul_event"
                        value="{{ old('judul_event') }}"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold">Kategori Event</label>
                    <select class="form-select bento-form-select" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori...</option>
                        <option value="Pengembangan Diri" {{ old('kategori') == 'Pengembangan Diri' ? 'selected' : '' }}>Pengembangan Diri</option>
                        <option value="Bisnis" {{ old('kategori') == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                        <option value="Teknologi" {{ old('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Desain" {{ old('kategori') == 'Desain' ? 'selected' : '' }}>Desain</option>
                        <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Event</label>
                    <textarea
                        class="form-control bento-form-control"
                        id="deskripsi"
                        name="deskripsi"
                        rows="3"
                        required
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="silabus" class="form-label fw-semibold">Silabus Materi</label>
                    <textarea
                        class="form-control bento-form-control"
                        id="silabus"
                        name="silabus"
                        rows="3"
                        required
                    >{{ old('silabus') }}</textarea>
                </div>

                <div class="col-md-4">
                    <label for="durasi_sesi" class="form-label fw-semibold">Durasi Sesi (Menit)</label>
                    <input
                        type="number"
                        class="form-control bento-form-control"
                        id="durasi_sesi"
                        name="durasi_sesi"
                        value="{{ old('durasi_sesi') }}"
                        min="1"
                        required
                    >
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Data
                </button>
                <a href="{{ route('event.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
