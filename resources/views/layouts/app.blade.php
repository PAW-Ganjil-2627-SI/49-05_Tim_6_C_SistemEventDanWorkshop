<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Event & Workshop')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bento-theme.css') }}">
</head>
<body class="bento-body">

    <div class="bento-shell">
        <aside class="bento-sidebar">
            <div class="bento-user-box">
                <div class="bento-avatar">
                    @auth
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    @else
                        <i class="bi bi-person"></i>
                    @endauth
                </div>
                <div>
                    <div class="text-muted small">Selamat datang,</div>
                    <div class="fw-bold">
                        @auth
                            {{ Auth::user()->username }}
                        @else
                            Pengunjung
                        @endauth
                    </div>
                </div>
            </div>

            <div class="bento-card bento-workspace-card">
                <div class="bento-workspace-badge">SE</div>
                <div class="min-w-0">
                    <div class="text-muted" style="font-size: 0.72rem;">Workspace</div>
                    <div class="fw-bold text-truncate" style="font-size: 0.9rem;">Sistem Event &amp; Workshop</div>
                </div>
            </div>

            <nav class="bento-card bento-nav-card" aria-label="Menu Utama">
                <a href="{{ route('event.index') }}"
                   class="bento-nav-link {{ request()->routeIs('home', 'event.*') ? 'active' : '' }}">
                    <span class="bento-nav-left">
                        <i class="bi bi-calendar2-event"></i>
                        <span>Master Event</span>
                    </span>
                </a>

                <a href="{{ route('speaker.index') }}"
                   class="bento-nav-link {{ request()->routeIs('speaker.*') ? 'active' : '' }}">
                    <span class="bento-nav-left">
                        <i class="bi bi-mic"></i>
                        <span>Pembicara</span>
                    </span>
                </a>

                <a href="{{ route('tiket.daftar') }}"
                   class="bento-nav-link {{ request()->routeIs('tiket.*') ? 'active' : '' }}">
                    <span class="bento-nav-left">
                        <i class="bi bi-ticket-perforated"></i>
                        <span>Tiket &amp; Kategori</span>
                    </span>
                </a>

                <a href="{{ route('pendaftaran.daftar') }}"
                   class="bento-nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                    <span class="bento-nav-left">
                        <i class="bi bi-people"></i>
                        <span>Biodata Peserta</span>
                    </span>
                </a>

                <a href="{{ route('cuaca.index') }}"
                   class="bento-nav-link {{ request()->routeIs('cuaca.*') ? 'active' : '' }}">
                    <span class="bento-nav-left">
                        <i class="bi bi-cloud-sun"></i>
                        <span>Info Cuaca</span>
                    </span>
                </a>
            </nav>

            @yield('sidebar-highlight')

            @yield('sidebar-quick-action')
        </aside>

        <main class="bento-main">
            <header class="bento-topbar">
                <div class="bento-title-group">
                    <h1 class="bento-page-title">@yield('page-title', 'Dashboard')</h1>
                    <span class="bento-role-pill">
                        @auth
                            Role: <strong class="text-dark">{{ ucfirst(Auth::user()->role) }}</strong>
                        @else
                            Mode Publik
                        @endauth
                    </span>
                </div>

                <div class="bento-topbar-actions">
                    @hasSection('show-search')
                        <div class="bento-search-wrap">
                            <input
                                type="text"
                                id="bentoSearchInput"
                                class="bento-search-input"
                                placeholder="Cari data..."
                                aria-label="Cari data"
                            >
                            <i class="bi bi-search bento-search-icon"></i>
                        </div>
                    @endif

                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-coral">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-coral">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                </div>
            </header>

            @if (session('success'))
                <div class="alert bento-alert-success alert-dismissible fade show mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert bento-alert-danger alert-dismissible fade show mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const searchInput = document.getElementById('bentoSearchInput');
            if (!searchInput) return;

            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                const rows = document.querySelectorAll('.bento-table tbody tr[data-searchable]');

                rows.forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
