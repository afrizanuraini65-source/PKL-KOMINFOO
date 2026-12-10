<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Presensi &amp; Logbook PKL Diskominfo Banyumas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #0F2C59;
            --navy-dark: #0A1E3E;
            --biru: #1D5D9B;
            --biru-muda: #E7F0FA;
            --latar: #F4F7FA;
            --sidebar-w: 248px;
        }

        body {
            background: var(--latar);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #243042;
            min-height: 100vh;
        }

        .app-sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-dark) 100%);
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 1rem .75rem;
            overflow-y: auto;
            flex: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem .9rem;
            border-radius: 10px;
            color: rgba(255, 255, 255, .82);
            text-decoration: none;
            font-size: .93rem;
            font-weight: 500;
            margin-bottom: .25rem;
            transition: background .15s, color .15s;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .sidebar-link.active {
            background: var(--biru);
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
        }

        .sidebar-footer {
            padding: .95rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, .1);
            background: rgba(0, 0, 0, .12);
        }

        .app-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            background: #fff;
            border-bottom: 1px solid #e5ecf4;
            padding: .75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--biru-muda);
            color: var(--navy);
            font-weight: 700;
            font-size: .8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 30, 62, .45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-sidebar.open { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .app-main { margin-left: 0; }
            .app-topbar { padding: .75rem 1rem; }
        }

        .card {
            border: 0;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 12px rgba(15, 44, 89, .05);
        }

        .card-header-clean {
            background: transparent;
            border-bottom: 1px solid #eef2f7;
            padding: .95rem 1.25rem;
        }

        .btn { transition: transform .1s ease, background-color .15s ease; }
        .btn:active { transform: scale(.98); }

        .btn-navy { background: var(--navy); color: #fff; border: 0; }
        .btn-navy:hover, .btn-navy:focus { background: var(--biru); color: #fff; }
        .btn-outline-navy { color: var(--navy); border-color: var(--navy); }
        .btn-outline-navy:hover { background: var(--biru); border-color: var(--biru); color: #fff; }

        .form-control:focus, .form-select:focus {
            border-color: var(--biru);
            box-shadow: 0 0 0 .2rem rgba(29, 93, 155, .15);
        }

        .table-kominfo thead th {
            background: var(--navy);
            color: #fff;
            font-weight: 500;
            font-size: .85rem;
            border: 0;
            white-space: nowrap;
            padding: .72rem .9rem;
        }
        .table-kominfo tbody td { padding: .76rem .9rem; vertical-align: middle; }
        .table-kominfo tbody tr:hover { background: #f3f7fc; }

        .badge-status {
            font-weight: 600;
            font-size: .77rem;
            padding: .4em .75em;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            white-space: nowrap;
        }
        .badge-soft-success, .badge-selesai { background: #DDF5E6; color: #166534; }
        .badge-soft-warning, .badge-proses { background: #FFF4CC; color: #854d0e; }
        .badge-soft-info { background: #E0F2FE; color: #075985; }
        .badge-soft-purple { background: #F3E8FF; color: #6b21a8; }
        .badge-soft-danger { background: #FEE2E2; color: #991b1b; }
        .badge-soft-secondary { background: #E2E8F0; color: #334155; }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .empty-state {
            padding: 2.75rem 1rem;
            text-align: center;
            color: #64748b;
        }
        .empty-state i {
            font-size: 2.25rem;
            color: #94a3b8;
            display: block;
            margin-bottom: .5rem;
        }

        @media print {
            .app-sidebar, .app-topbar, .sidebar-backdrop, .no-print, .col-aksi { display: none !important; }
            .app-main { margin-left: 0 !important; }
            body { background: #fff; }
            .card { box-shadow: none; border: 1px solid #cbd5e1; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php($authUser = auth()->user())

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <aside class="app-sidebar" id="appSidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none">
                <span class="brand-mark"><i class="bi bi-building-check"></i></span>
                <div class="lh-sm">
                    <div class="fw-bold" style="font-size:.95rem">PKL Diskominfo</div>
                    <small class="opacity-75" style="font-size:.72rem">Kabupaten Banyumas</small>
                </div>
            </a>
            <button type="button" class="btn btn-sm text-white d-lg-none" onclick="toggleSidebar(false)" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('presensi.index') }}" class="sidebar-link {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                <i class="bi bi-fingerprint"></i><span>Presensi</span>
            </a>
            <a href="{{ route('logbooks.index') }}" class="sidebar-link {{ request()->routeIs('logbooks.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i><span>Logbook</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i><span>Profil</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="avatar-circle" style="background:rgba(255,255,255,.16);color:#fff">{{ $authUser->inisial() }}</span>
                <div class="overflow-hidden lh-sm">
                    <div class="fw-semibold text-truncate small">{{ $authUser->name }}</div>
                    <div class="opacity-75 text-truncate" style="font-size:.72rem">{{ $authUser->bidangPenempatan()->nama_bidang }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light border d-lg-none" onclick="toggleSidebar(true)" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h6 class="fw-bold mb-0" style="color:var(--navy)">@yield('page-title', 'Dashboard')</h6>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-inline">
                    <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
                </span>
                <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                    <span class="avatar-circle">{{ $authUser->inisial() }}</span>
                    <span class="small fw-semibold d-none d-sm-inline">{{ $authUser->name }}</span>
                </a>
            </div>
        </header>

        <main class="container-fluid p-3 p-lg-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm no-print" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-muted small py-3 border-top bg-white no-print">
            &copy; {{ date('Y') }} {{ config('pkl.instansi') }} — Presensi &amp; Logbook PKL
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar(open) {
            document.getElementById('appSidebar').classList.toggle('open', open);
            document.getElementById('sidebarBackdrop').classList.toggle('show', open);
        }
    </script>
    @stack('scripts')
</body>
</html>
