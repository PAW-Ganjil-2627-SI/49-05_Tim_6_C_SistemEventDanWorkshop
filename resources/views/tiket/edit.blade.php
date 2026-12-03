@extends('layouts.app')

@section('title', 'Edit Tiket - Sistem Event & Workshop')
@section('page-title', 'Edit Tiket')

@section('sidebar-highlight')
    <div class="bento-red-card">
        <span class="bento-pill-white mb-3">Sedang Mengedit</span>
        <div class="fw-bold mb-1">Tiket {{ $tiket->tipe_tiket }}</div>
        <div class="small opacity-75">Harga: Rp {{ number_format($tiket->harga_tiket, 0, ',', '.') }} · Kuota: {{ $tiket->kuota }}</div>
    </div>
@endsection

@section('content')
    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Formulir Edit Tiket</h2>
                <div class="text-muted small">Perbarui rincian kategori tiket yang dipilih.</div>
            </div>
            <a href="{{ route('tiket.daftar') }}" class="btn btn-soft">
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

        <form action="{{ route('tiket.update', $tiket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="tipeTiket" class="form-label fw-semibold">Tipe Tiket</label>
                    <select class="form-select bento-form-select" id="tipeTiket" name="tipe_tiket" required>
                        <option value="">Pilih Tipe Tiket...</option>
                        <option value="Early Bird" {{ old('tipe_tiket', $tiket->tipe_tiket) == 'Early Bird' ? 'selected' : '' }}>Early Bird</option>
                        <option value="VIP" {{ old('tipe_tiket', $tiket->tipe_tiket) == 'VIP' ? 'selected' : '' }}>VIP</option>
                        <option value="Regular" {{ old('tipe_tiket', $tiket->tipe_tiket) == 'Regular' ? 'selected' : '' }}>Regular</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="hargaTiket" class="form-label fw-semibold">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control bento-form-control" id="hargaTiket" name="harga_tiket" value="{{ old('harga_tiket', $tiket->harga_tiket) }}" min="0" required>
                </div>

                <div class="col-md-4">
                    <label for="kuotaTiket" class="form-label fw-semibold">Kuota</label>
                    <input type="number" class="form-control bento-form-control" id="kuotaTiket" name="kuota" value="{{ old('kuota', $tiket->kuota) }}" min="1" required>
                </div>

                <div class="col-12">
                    <label for="fasilitasBenefit" class="form-label fw-semibold">Fasilitas Benefit</label>
                    <textarea class="form-control bento-form-control" id="fasilitasBenefit" name="fasilitas" rows="3" required>{{ old('fasilitas', $tiket->fasilitas) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-coral">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Tiket
                </button>
                <a href="{{ route('tiket.daftar') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection
