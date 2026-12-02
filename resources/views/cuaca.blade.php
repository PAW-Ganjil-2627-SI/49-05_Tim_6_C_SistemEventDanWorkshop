<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prakiraan Cuaca - BMKG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Sistem Event & Workshop</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/events">Daftar Event</a>
                <a class="nav-link active" href="/cuaca">Info Cuaca</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="card shadow-sm p-4 bg-white rounded border-0">
            <h1 class="h4 text-primary mb-1">Prakiraan Cuaca (BMKG)</h1>
            <p class="text-muted mb-4">Lokasi: <strong>{{ $lokasi }}</strong></p>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Waktu (Lokal)</th>
                            <th>Kondisi Cuaca</th>
                            <th>Suhu</th>
                            <th>Kelembapan</th>
                            <th>Kecepatan Angin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $item)
                            <tr>
                                <td>{{ $item['local_datetime'] }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $item['weather_desc'] }}
                                    </span>
                                </td>
                                <td>{{ $item['t'] }} °C</td>
                                <td>{{ $item['hu'] }} %</td>
                                <td>{{ $item['ws'] }} km/jam</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>