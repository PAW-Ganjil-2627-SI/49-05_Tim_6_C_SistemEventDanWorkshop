@extends('layouts.app')

@section('title', 'Tambah Pembicara - Sistem Event & Workshop')
@section('page-title', 'Tambah Pembicara')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Panduan Input</span>
        <div class="fw-semibold mb-1">Profil Pembicara</div>
        <div class="small opacity-75">Isi nama, keahlian utama, asal institusi, dan tautan portofolio yang valid.</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Formulir Tambah Data Pembicara</h2>
                <div class="text-muted small">Tambahkan pemateri baru ke dalam sistem.</div>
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

        <form action="{{ route('speaker.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_pembicara" class="form-label fw-semibold">Nama Pembicara</label>
                    <input type="text" class="form-control bento-form-control" id="nama_pembicara" name="nama_pembicara" value="{{ old('nama_pembicara') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="institusi" class="form-label fw-semibold">Riwayat Institusi</label>
                    <input type="text" class="form-control bento-form-control" id="institusi" name="institusi" value="{{ old('institusi') }}" required>
                </div>

                <div class="col-12">
                    <label for="keahlian" class="form-label fw-semibold">Profil Keahlian</label>
                    <textarea class="form-control bento-form-control" id="keahlian" name="keahlian" rows="3" required>{{ old('keahlian') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="portofolio" class="form-label fw-semibold">Tautan Portofolio (URL)</label>
                    <input type="url" class="form-control bento-form-control" id="portofolio" name="portofolio" value="{{ old('portofolio') }}" placeholder="https://...">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
                </button>
                <a href="{{ route('speaker.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
