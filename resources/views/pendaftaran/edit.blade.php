@extends('layouts.app')

@section('title', 'Edit Peserta Event - Sistem Event & Workshop')
@section('page-title', 'Edit Peserta')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Sedang Mengedit</span>
        <div class="fw-bold mb-1">{{ $pendaftaran->nama_peserta }}</div>
        <div class="small opacity-75">{{ $pendaftaran->instansi_kampus }}</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Formulir Edit Peserta</h2>
                <div class="text-muted small">Perbarui biodata peserta yang dipilih.</div>
            </div>
            <a href="{{ route('pendaftaran.daftar') }}" class="btn btn-soft">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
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

        <form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_peserta" class="form-label fw-semibold">Nama Peserta</label>
                    <input
                        type="text"
                        class="form-control bento-form-control"
                        id="nama_peserta"
                        name="nama_peserta"
                        value="{{ old('nama_peserta', $pendaftaran->nama_peserta) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="instansi_kampus" class="form-label fw-semibold">Asal Instansi / Kampus</label>
                    <input
                        type="text"
                        class="form-control bento-form-control"
                        id="instansi_kampus"
                        name="instansi_kampus"
                        value="{{ old('instansi_kampus', $pendaftaran->instansi_kampus) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="nomor_kontak" class="form-label fw-semibold">Nomor Kontak (WhatsApp)</label>
                    <input
                        type="tel"
                        class="form-control bento-form-control"
                        id="nomor_kontak"
                        name="nomor_kontak"
                        value="{{ old('nomor_kontak', $pendaftaran->nomor_kontak) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="email_aktif" class="form-label fw-semibold">Email Aktif</label>
                    <input
                        type="email"
                        class="form-control bento-form-control"
                        id="email_aktif"
                        name="email_aktif"
                        value="{{ old('email_aktif', $pendaftaran->email_aktif) }}"
                        required
                    >
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Update Data
                </button>
                <a href="{{ route('pendaftaran.daftar') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
