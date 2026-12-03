@extends('layouts.app')

@section('title', 'Daftar Master Event - Sistem Event & Workshop')
@section('page-title', 'Master Event')
@section('show-search', true)

@section('sidebar-highlight')
    <div class="bento-red-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.95rem;">Ringkasan Event</span>
            <span class="small opacity-75">Aktif</span>
        </div>
        <span class="bento-pill-white mb-3">{{ $events->pluck('kategori')->unique()->count() }} Kategori</span>
        <div class="d-flex justify-content-between align-items-end mt-2">
            <div>
                <div class="small opacity-75">Total Sesi</div>
                <div class="fw-bold fs-4">{{ $events->sum('durasi_sesi') }} <span class="fs-6 fw-normal">Menit</span></div>
            </div>
            <div class="text-end">
                <div class="small opacity-75">Event</div>
                <div class="fw-bold fs-4">{{ $events->count() }}</div>
            </div>
        </div>
    </div>
@endsection

@section('sidebar-quick-action')
    @can('create', \App\Models\Event::class)
        <a href="{{ route('event.create') }}" class="bento-dashed-action">
            <span class="bento-plus-circle"><i class="bi bi-plus-lg"></i></span>
            <span>Tambah Event Baru</span>
        </a>
    @endcan
@endsection

@section('content')
    <div class="bento-stats-grid">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Total Master Event</span>
                <span class="bento-badge-coral">Terdaftar</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $events->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min($events->count() * 20, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Rata-rata Durasi</span>
                <span class="bento-badge-coral">Menit</span>
            </div>
            <div class="bento-stat-value mb-3">
                {{ $events->count() ? round($events->avg('durasi_sesi')) : 0 }}
            </div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: 75%;"></div>
            </div>
        </div>

        <div class="bento-red-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Kategori Terbanyak</span>
                <i class="bi bi-stars fs-5"></i>
            </div>
            <div class="fw-bold fs-3 my-1">
                {{ $events->groupBy('kategori')->sortByDesc->count()->keys()->first() ?? '-' }}
            </div>
            <div class="small opacity-75">Modul Manajemen Event &amp; Workshop</div>
        </div>
    </div>

    <div class="bento-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Daftar Master Event</h2>
                <div class="text-muted small">Kelola seluruh jadwal, kategori, dan silabus event.</div>
            </div>

            @can('create', \App\Models\Event::class)
                <a href="{{ route('event.create') }}" class="btn btn-coral">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Event Baru
                </a>
            @endcan
        </div>

        <div class="bento-table-wrap">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Event</th>
                        <th>Deskripsi</th>
                        <th>Kategori</th>
                        <th>Silabus</th>
                        <th>Durasi Sesi</th>
                        @auth
                            @if (Auth::user()->hasRole('admin', 'panitia'))
                                <th>Aksi</th>
                            @endif
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $item)
                        <tr data-searchable>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-bold text-dark">{{ $item->judul_event }}</td>
                            <td class="text-muted">{{ $item->deskripsi }}</td>
                            <td>
                                <span class="bento-badge-coral">{{ $item->kategori }}</span>
                            </td>
                            <td>{{ $item->silabus }}</td>
                            <td class="text-nowrap fw-semibold">{{ $item->durasi_sesi }} Menit</td>
                            @auth
                                @if (Auth::user()->hasRole('admin', 'panitia'))
                                    <td class="text-nowrap">
                                        @can('update', $item)
                                            <a href="{{ route('event.edit', $item->id) }}" class="btn-amber-sm me-1">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $item)
                                            <form action="{{ route('event.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-coral-sm">Hapus</button>
                                            </form>
                                        @endcan
                                    </td>
                                @endif
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data event.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
