@extends('layouts.app')

@section('title', 'Edit Pembicara - Sistem Event & Workshop')
@section('page-title', 'Edit Pembicara')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Sedang Mengedit</span>
        <div class="fw-bold mb-1">{{ $speaker->nama_pembicara }}</div>
        <div class="small opacity-75">{{ $speaker->keahlian }} — {{ $speaker->institusi }}</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Edit Data Pembicara</h2>
                <div class="text-muted small">Perbarui informasi pembicara yang dipilih.</div>
            </div>
            <a href="{{ route('speaker.index') }}" class="btn btn-soft">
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

        <form action="{{ route('speaker.update', $speaker->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_pembicara" class="form-label fw-semibold">Nama Pembicara</label>
                    <input type="text" class="form-control bento-form-control" id="nama_pembicara" name="nama_pembicara" value="{{ old('nama_pembicara', $speaker->nama_pembicara) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="institusi" class="form-label fw-semibold">Institusi / Perusahaan</label>
                    <input type="text" class="form-control bento-form-control" id="institusi" name="institusi" value="{{ old('institusi', $speaker->institusi) }}" required>
                </div>

                <div class="col-12">
                    <label for="keahlian" class="form-label fw-semibold">Keahlian</label>
                    <input type="text" class="form-control bento-form-control" id="keahlian" name="keahlian" value="{{ old('keahlian', $speaker->keahlian) }}" required>
                </div>

                <div class="col-12">
                    <label for="portofolio" class="form-label fw-semibold">Link Portofolio (URL)</label>
                    <input type="url" class="form-control bento-form-control" id="portofolio" name="portofolio" value="{{ old('portofolio', $speaker->portofolio) }}">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('speaker.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
