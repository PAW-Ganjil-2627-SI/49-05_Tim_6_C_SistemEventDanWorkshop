@extends('layouts.app')

@section('title', 'Daftar Pembicara - Sistem Event & Workshop')
@section('page-title', 'Pembicara / Speaker')
@section('show-search', true)

@section('sidebar-highlight')
    <div class="bento-red-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.95rem;">Ringkasan Speaker</span>
            <span class="small opacity-75">Aktif</span>
        </div>
        <span class="bento-pill-white mb-3">{{ $speaker->pluck('institusi')->filter()->unique()->count() }} Institusi</span>
        <div class="d-flex justify-content-between align-items-end mt-2">
            <div>
                <div class="small opacity-75">Portofolio</div>
                <div class="fw-bold fs-4">{{ $speaker->whereNotNull('portofolio')->count() }}</div>
            </div>
            <div class="text-end">
                <div class="small opacity-75">Pembicara</div>
                <div class="fw-bold fs-4">{{ $speaker->count() }}</div>
            </div>
        </div>
    </div>
@endsection

@section('sidebar-quick-action')
    @can('kelola-speaker')
        <a href="{{ route('speaker.create') }}" class="bento-dashed-action">
            <span class="bento-plus-circle"><i class="bi bi-plus-lg"></i></span>
            <span>Tambah Pembicara</span>
        </a>
    @endcan
@endsection

@section('content')
    <div class="bento-stats-grid">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Total Pembicara</span>
                <span class="bento-badge-coral">Terdaftar</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $speaker->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min($speaker->count() * 20, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Asal Institusi</span>
                <span class="bento-badge-coral">Unik</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $speaker->pluck('institusi')->filter()->unique()->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: 70%;"></div>
            </div>
        </div>

        <div class="bento-red-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Bidang Keahlian</span>
                <i class="bi bi-mic fs-5"></i>
            </div>
            <div class="fw-bold fs-3 my-1">{{ $speaker->pluck('keahlian')->filter()->unique()->count() }} Bidang</div>
            <div class="small opacity-75">Modul Manajemen Pembicara</div>
        </div>
    </div>

    <div class="bento-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Daftar Pembicara / Speaker</h2>
                <div class="text-muted small">Daftar pemateri dan portofolio keahlian acara.</div>
            </div>

            @can('kelola-speaker')
                <a href="{{ route('speaker.create') }}" class="btn btn-coral">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pembicara
                </a>
            @endcan
        </div>

        <div class="bento-table-wrap">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Pembicara</th>
                        <th>Keahlian</th>
                        <th>Institusi</th>
                        <th>Portofolio</th>
                        @auth
                            <th>Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($speaker as $item)
                        <tr data-searchable>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-bold text-dark">{{ $item->nama_pembicara }}</td>
                            <td>
                                <span class="bento-badge-coral">{{ $item->keahlian }}</span>
                            </td>
                            <td class="text-muted">{{ $item->institusi }}</td>
                            <td>
                                @if ($item->portofolio)
                                    <a href="{{ $item->portofolio }}" target="_blank" class="btn btn-soft btn-sm">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Portfolio
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            @auth
                                <td class="text-nowrap">
                                    @can('update', $item)
                                        <a href="{{ route('speaker.edit', $item) }}" class="btn-amber-sm me-1">Edit</a>
                                    @endcan

                                    @can('delete', $item)
                                        <form action="{{ route('speaker.destroy', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-coral-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pembicara ini?')">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? 6 : 5 }}" class="text-center text-muted py-4">
                                Belum ada data pembicara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
