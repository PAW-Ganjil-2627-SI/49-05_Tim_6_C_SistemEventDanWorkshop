@extends('layouts.app')

@section('title', 'Daftar Kategori Tiket - Sistem Event & Workshop')
@section('page-title', 'Tiket & Kategori')
@section('show-search', true)

@section('sidebar-highlight')
    <div class="bento-red-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.95rem;">Ringkasan Tiket</span>
            <span class="small opacity-75">Tersedia</span>
        </div>
        <span class="bento-pill-white mb-3">{{ $tiket->count() }} Kategori Tiket</span>
        <div class="d-flex justify-content-between align-items-end mt-2">
            <div>
                <div class="small opacity-75">Total Kuota</div>
                <div class="fw-bold fs-4">{{ $tiket->sum('kuota') }}</div>
            </div>
            <div class="text-end">
                <div class="small opacity-75">Terendah</div>
                <div class="fw-bold fs-6">
                    Rp {{ number_format($tiket->min('harga_tiket') ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('sidebar-quick-action')
    @if (Auth::check() && Auth::user()->hasRole('admin', 'petugas'))
        <a href="{{ route('tiket.index') }}" class="bento-dashed-action">
            <span class="bento-plus-circle"><i class="bi bi-plus-lg"></i></span>
            <span>Tambah Tiket Baru</span>
        </a>
    @endif
@endsection

@section('content')
    <div class="bento-stats-grid">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Kategori Tiket</span>
                <span class="bento-badge-coral">Aktif</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $tiket->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min($tiket->count() * 25, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Total Kuota Tiket</span>
                <span class="bento-badge-coral">Kursi</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $tiket->sum('kuota') }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: 80%;"></div>
            </div>
        </div>

        <div class="bento-red-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Harga Tertinggi</span>
                <i class="bi bi-ticket-perforated fs-5"></i>
            </div>
            <div class="fw-bold fs-4 my-1">
                Rp {{ number_format($tiket->max('harga_tiket') ?? 0, 0, ',', '.') }}
            </div>
            <div class="small opacity-75">Modul Manajemen Tiket &amp; Kategori</div>
        </div>
    </div>

    <div class="bento-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Daftar Kategori Tiket</h2>
                <div class="text-muted small">Kelola tipe tiket, harga, kuota, dan benefit peserta.</div>
            </div>

            @if (Auth::check() && Auth::user()->hasRole('admin', 'petugas'))
                <a href="{{ route('tiket.index') }}" class="btn btn-coral">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Tiket Baru
                </a>
            @endif
        </div>

        <div class="bento-table-wrap">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tipe Tiket</th>
                        <th>Harga (Rp)</th>
                        <th>Kuota</th>
                        <th>Fasilitas Benefit</th>
                        @auth
                            <th>Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tiket as $item)
                        <tr data-searchable>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="bento-badge-coral">{{ $item->tipe_tiket }}</span>
                            </td>
                            <td class="fw-bold text-dark text-nowrap">
                                Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}
                            </td>
                            <td class="fw-semibold">{{ $item->kuota }}</td>
                            <td class="text-muted">{{ $item->fasilitas }}</td>
                            @auth
                                <td class="text-nowrap">
                                    @can('update', $item)
                                        <a href="{{ route('tiket.edit', $item->id) }}" class="btn-amber-sm me-1">Edit</a>
                                    @endcan

                                    @can('hapus-tiket')
                                        @can('delete', $item)
                                            <form
                                                action="{{ route('tiket.destroy', $item->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus tiket ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-coral-sm">Hapus</button>
                                            </form>
                                        @endcan
                                    @endcan
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? 6 : 5 }}" class="text-center text-muted py-4">
                                Belum ada data tiket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
