@extends('layouts.app')

@section('title', 'Edit Master Event - Sistem Event & Workshop')
@section('page-title', 'Edit Master Event')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Sedang Mengedit</span>
        <div class="fw-bold mb-1">{{ $event->judul_event }}</div>
        <div class="small opacity-75">Kategori: {{ $event->kategori }} ({{ $event->durasi_sesi }} Menit)</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Formulir Edit Master Event</h2>
                <div class="text-muted small">Perbarui informasi event yang dipilih.</div>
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

        <form action="{{ route('event.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="judul_event" class="form-label fw-semibold">Judul Event</label>
                    <input
                        type="text"
                        class="form-control bento-form-control"
                        id="judul_event"
                        name="judul_event"
                        value="{{ old('judul_event', $event->judul_event) }}"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold">Kategori Event</label>
                    <select class="form-select bento-form-select" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori...</option>
                        @foreach (['Pengembangan Diri', 'Bisnis', 'Teknologi', 'Desain', 'Lainnya'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $event->kategori) == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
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
                    >{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="silabus" class="form-label fw-semibold">Silabus Materi</label>
                    <textarea
                        class="form-control bento-form-control"
                        id="silabus"
                        name="silabus"
                        rows="3"
                        required
                    >{{ old('silabus', $event->silabus) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label for="durasi_sesi" class="form-label fw-semibold">Durasi Sesi (Menit)</label>
                    <input
                        type="number"
                        class="form-control bento-form-control"
                        id="durasi_sesi"
                        name="durasi_sesi"
                        value="{{ old('durasi_sesi', $event->durasi_sesi) }}"
                        min="1"
                        required
                    >
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('event.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
