<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Event &amp; Workshop - Daftar Master Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('event.index') }}">
                Sistem Event &amp; Workshop
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEvent" aria-controls="navbarEvent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarEvent">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="{{ route('event.index') }}">Daftar Event</a>
                    </li>
                    @can('create', \App\Models\Event::class)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('event.create') }}">Tambah Event</a>
                        </li>
                    @endcan
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('speaker.index') }}">Speaker</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tiket.daftar') }}">Tiket</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text text-white-50 small ms-lg-2">
                                {{ Auth::user()->username }} ({{ Auth::user()->role }})
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm text-primary fw-semibold" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="text-primary fw-bold mb-0">Daftar Master Event</h3>

                    @can('create', \App\Models\Event::class)
                        <a href="{{ route('event.create') }}" class="btn btn-success">
                            + Tambah Event Baru
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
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
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->judul_event }}</td>
                                    <td>{{ $item->deskripsi }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ $item->kategori }}</span>
                                    </td>
                                    <td>{{ $item->silabus }}</td>
                                    <td class="text-nowrap">{{ $item->durasi_sesi }} Menit</td>
                                    @auth
                                        @if (Auth::user()->hasRole('admin', 'panitia'))
                                            <td class="text-nowrap">
                                                @can('update', $item)
                                                    <a href="{{ route('event.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                @endcan

                                                @can('delete', $item)
                                                    <form action="{{ route('event.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
