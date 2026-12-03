@extends('layouts.app')

@section('title', 'Daftar Peserta & Biodata Event - Sistem Event & Workshop')
@section('page-title', 'Biodata Peserta')
@section('show-search', true)

@section('sidebar-highlight')
    <div class="bento-red-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.95rem;">Ringkasan Peserta</span>
            <span class="small opacity-75">Aktif</span>
        </div>
        <span class="bento-pill-white mb-3">{{ $pendaftaran->pluck('instansi_kampus')->filter()->unique()->count() }} Instansi</span>
        <div class="d-flex justify-content-between align-items-end mt-2">
            <div>
                <div class="small opacity-75">Email Terdata</div>
                <div class="fw-bold fs-4">{{ $pendaftaran->whereNotNull('email_aktif')->count() }}</div>
            </div>
            <div class="text-end">
                <div class="small opacity-75">Peserta</div>
                <div class="fw-bold fs-4">{{ $pendaftaran->count() }}</div>
            </div>
        </div>
    </div>
@endsection

@section('sidebar-quick-action')
    <a href="{{ route('pendaftaran.tambah') }}" class="bento-dashed-action">
        <span class="bento-plus-circle"><i class="bi bi-plus-lg"></i></span>
        <span>Tambah Peserta</span>
    </a>
@endsection

@section('content')
    <div class="bento-stats-grid">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Total Peserta</span>
                <span class="bento-badge-coral">Terdaftar</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $pendaftaran->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min($pendaftaran->count() * 15, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Asal Instansi / Kampus</span>
                <span class="bento-badge-coral">Unik</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $pendaftaran->pluck('instansi_kampus')->filter()->unique()->count() }}</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: 72%;"></div>
            </div>
        </div>

        <div class="bento-red-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Pendaftaran Publik</span>
                <i class="bi bi-people fs-5"></i>
            </div>
            <div class="fw-bold fs-4 my-1">Terbuka</div>
            <div class="small opacity-75">Pengunjung dapat mendaftar; admin dapat edit &amp; hapus</div>
        </div>
    </div>

    <div class="bento-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Daftar Peserta Event &amp; Workshop</h2>
                <div class="text-muted small">Data biodata dan kontak peserta yang terdaftar.</div>
            </div>

            <a href="{{ route('pendaftaran.tambah') }}" class="btn btn-coral">
                <i class="bi bi-plus-lg me-1"></i> Tambah Peserta
            </a>
        </div>

        <div class="bento-table-wrap">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Peserta</th>
                        <th>Asal Instansi / Kampus</th>
                        <th>Nomor Kontak</th>
                        <th>Email Aktif</th>
                        @can('update', App\Models\Pendaftaran::class)
                            <th>Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $index => $row)
                        <tr data-searchable>
                            <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $row->nama_peserta }}</td>
                            <td>
                                <span class="bento-badge-coral">{{ $row->instansi_kampus }}</span>
                            </td>
                            <td class="text-nowrap fw-semibold">{{ $row->nomor_kontak }}</td>
                            <td class="text-muted">{{ $row->email_aktif }}</td>
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <td class="text-nowrap">
                                    @can('update', $row)
                                        <a href="{{ route('pendaftaran.edit', $row->id) }}" class="btn-amber-sm me-1">Edit</a>
                                    @endcan

                                    @can('delete', $row)
                                        <form action="{{ route('pendaftaran.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-coral-sm">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->check() && auth()->user()->role === 'admin') ? 6 : 5 }}" class="text-center text-muted py-4">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
