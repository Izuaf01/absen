<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Absensi SMA') }} - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f1f5f9; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
            box-shadow: 4px 0 24px rgba(0,0,0,.18);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -.3px;
        }
        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.55);
            border-radius: 8px;
            padding: .5rem .75rem;
            font-size: .875rem;
            font-weight: 500;
            transition: all .2s ease;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .sidebar .nav-link i { font-size: 1rem; }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(99,102,241,.35), rgba(99,102,241,.1));
            border-left: 3px solid #6366f1;
        }
        .sidebar-heading {
            color: rgba(255,255,255,.3);
            font-size: .65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1rem;
            padding: .5rem .75rem .25rem;
        }
        .sidebar hr { border-color: rgba(255,255,255,.08); }

        /* User badge */
        .user-badge {
            background: rgba(255,255,255,.06);
            border-radius: 10px;
            padding: .65rem .75rem;
            color: rgba(255,255,255,.8);
            font-size: .82rem;
            font-weight: 500;
            cursor: pointer;
            transition: background .2s;
        }
        .user-badge:hover { background: rgba(255,255,255,.1); }
        .user-avatar {
            width: 30px; height: 30px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .75rem; font-weight: 700; color: #fff;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .875rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }
        .topbar-date {
            font-size: .78rem;
            color: #94a3b8;
            font-weight: 500;
        }

        /* Content */
        .content-wrapper { min-height: 100vh; }
        .main-content { padding: 1.5rem; }

        /* Cards */
        .card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 4px rgba(0,0,0,.04) !important;
        }
        .card-header {
            background: #fff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: .875rem 1.25rem !important;
            border-radius: 12px 12px 0 0 !important;
            font-size: .9rem;
            font-weight: 600;
            color: #0f172a;
        }

        /* Tables */
        .table thead th {
            background: #f8fafc;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05rem;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1rem;
        }
        .table tbody td {
            font-size: .875rem;
            color: #334155;
            padding: .75rem 1rem;
            vertical-align: middle;
        }
        .table tbody tr:hover { background-color: #f8fafc; }

        /* Buttons */
        .btn { border-radius: 8px; font-size: .85rem; font-weight: 500; }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            box-shadow: 0 4px 12px rgba(99,102,241,.3);
        }
        .btn-sm { padding: .35rem .75rem; font-size: .8rem; }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            font-size: .875rem;
        }
        .alert-success { background: #dcfce7; color: #15803d; }
        .alert-danger  { background: #fee2e2; color: #b91c1c; }

        /* Forms */
        .form-control, .form-select {
            border-radius: 8px;
            border-color: #e2e8f0;
            font-size: .875rem;
            padding: .5rem .85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }
        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: .35rem;
        }

        /* Badge */
        .badge { border-radius: 6px; font-weight: 600; font-size: .72rem; }

        /* Scrollbar (sidebar) */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 2px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <nav class="sidebar d-flex flex-column p-3">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-4 text-decoration-none sidebar-brand gap-2">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill text-white" style="font-size:.9rem"></i>
            </div>
            <span>Absensi SMA</span>
        </a>

        <ul class="nav flex-column mb-auto gap-1">
            <li>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>

            @role('admin')
            <li><span class="sidebar-heading">Master Data</span></li>
            <li>
                <a href="{{ route('admin.kelas.index') }}" class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Kelas
                </a>
            </li>
            <li>
                <a href="{{ route('admin.guru.index') }}" class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Guru
                </a>
            </li>
            <li>
                <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Siswa
                </a>
            </li>
            <li>
                <a href="{{ route('admin.mapel.index') }}" class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i> Mata Pelajaran
                </a>
            </li>
            <li>
                <a href="{{ route('admin.jadwal.index') }}" class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Jadwal
                </a>
            </li>
            @endrole

            @hasanyrole('guru|admin')
            <li><span class="sidebar-heading">Absensi</span></li>
            <li>
                <a href="{{ route('guru.absensi.index') }}" class="nav-link {{ request()->routeIs('guru.absensi.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Input Absensi
                </a>
            </li>
            <li>
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
            </li>
            @endhasanyrole
        </ul>

        <hr>
        <div class="dropdown">
            <div class="user-badge d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <span class="text-truncate flex-grow-1" style="max-width:130px;">{{ Auth::user()->name }}</span>
                <i class="bi bi-chevron-up" style="font-size:.7rem; opacity:.5"></i>
            </div>
            <ul class="dropdown-menu shadow-lg" style="border-radius:12px;min-width:200px;border:1px solid #e2e8f0;background:#fff;padding:.5rem;">
                <li>
                    <div style="padding:.5rem .75rem;">
                        <div style="font-size:.8rem;font-weight:600;color:#0f172a;">{{ Auth::user()->name }}</div>
                        <div style="font-size:.73rem;color:#94a3b8;margin-top:1px;">{{ Auth::user()->email }}</div>
                    </div>
                </li>
                <li><hr style="border-color:#f1f5f9;margin:.35rem 0;"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item d-flex align-items-center gap-2 rounded-2" type="submit"
                                style="font-size:.85rem;color:#ef4444;font-weight:500;padding:.45rem .75rem;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Main Content --}}
    <div class="content-wrapper flex-grow-1 d-flex flex-column">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
            </div>
            <div class="topbar-date d-flex align-items-center gap-2">
                <i class="bi bi-calendar2"></i>
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </div>
        </header>

        <main class="main-content flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
