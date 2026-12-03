@extends('layouts.app')

@section('title', 'Prakiraan Cuaca (BMKG) - Sistem Event & Workshop')
@section('page-title', 'Info Cuaca (BMKG)')
@section('show-search', true)

@section('sidebar-highlight')
    <div class="bento-red-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.95rem;">Sumber Data API</span>
            <span class="small opacity-75">Live</span>
        </div>
        <span class="bento-pill-white mb-3">BMKG Publik</span>
        <div class="small opacity-75 mb-1">Lokasi Pantauan</div>
        <div class="fw-semibold" style="font-size: 0.9rem;">{{ $lokasi }}</div>
    </div>
@endsection

@section('content')
    @php
        $cuacaPertama = $daftar[0] ?? null;
    @endphp

    <div class="bento-stats-grid">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Suhu Terdekat</span>
                <span class="bento-badge-coral">°C</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $cuacaPertama['t'] ?? '-' }}°</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min(($cuacaPertama['t'] ?? 0) * 2.5, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Kelembapan</span>
                <span class="bento-badge-coral">Persen</span>
            </div>
            <div class="bento-stat-value mb-3">{{ $cuacaPertama['hu'] ?? '-' }}%</div>
            <div class="bento-progress-track">
                <div class="bento-progress-fill" style="width: {{ min($cuacaPertama['hu'] ?? 0, 100) }}%;"></div>
            </div>
        </div>

        <div class="bento-red-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Kondisi Saat Ini</span>
                <i class="bi bi-cloud-sun fs-5"></i>
            </div>
            <div class="fw-bold fs-4 my-1">{{ $cuacaPertama['weather_desc'] ?? '-' }}</div>
            <div class="small opacity-75">Angin {{ $cuacaPertama['ws'] ?? '-' }} km/jam · {{ count($daftar) }} jadwal</div>
        </div>
    </div>

    <div class="bento-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Prakiraan Cuaca (BMKG)</h2>
                <div class="text-muted small">Lokasi: <strong class="text-dark">{{ $lokasi }}</strong></div>
            </div>
            <span class="bento-badge-solid-coral">
                <i class="bi bi-broadcast me-1"></i> API BMKG
            </span>
        </div>

        <div class="bento-table-wrap">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Waktu (Lokal)</th>
                        <th>Kondisi Cuaca</th>
                        <th>Suhu</th>
                        <th>Kelembapan</th>
                        <th>Kecepatan Angin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $item)
                        <tr data-searchable>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark text-nowrap">{{ $item['local_datetime'] }}</td>
                            <td>
                                <span class="bento-badge-coral">{{ $item['weather_desc'] }}</span>
                            </td>
                            <td class="fw-bold">{{ $item['t'] }} °C</td>
                            <td>{{ $item['hu'] }} %</td>
                            <td>{{ $item['ws'] }} km/jam</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Data prakiraan cuaca belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
