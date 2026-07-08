<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Artha Wangsa Sentosa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --forest      : #2A4A1E;
            --green-main  : #3E6B2A;
            --green-mid   : #5E8F3E;
            --green-light : #8EBF6A;
            --sage        : #C5DBA8;
            --sage-pale   : #E8F3DA;
            --cream       : #F5F7F0;
            --ivory       : #FDFDF8;
            --gold        : #C8A84B;
            --dark        : #1C2E14;
            --mid         : #5A6651;
            --border      : #D4E4C0;
            --radius      : 10px;
            --radius-sm   : 8px;
            --shadow      : 0 2px 12px rgba(30,60,20,.08);
            --shadow-md   : 0 10px 32px rgba(30,60,20,.14);
            --danger      : #B4413A;
            --danger-soft : rgba(180,65,58,.1);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            color: var(--dark);
            background: var(--cream);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }

        .admin-shell { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ─────────────────────────────── */
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--forest);
            color: var(--sage-pale);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            padding: 1.75rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand .name { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.15rem; color: var(--ivory); }
        .sidebar-brand .role {
            display: inline-block; margin-top: .5rem;
            font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
            padding: .25rem .6rem; border-radius: 50px;
            background: var(--gold); color: var(--forest);
        }
        .sidebar-nav { flex: 1; padding: 1.25rem .75rem; overflow-y: auto; }
        .sidebar-nav .group-label {
            font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            color: rgba(232,243,218,.45); padding: .5rem .75rem .4rem;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: .65rem;
            padding: .65rem .75rem; border-radius: var(--radius-sm);
            font-size: .88rem; font-weight: 500; color: var(--sage-pale);
            margin-bottom: .15rem; transition: background .15s, color .15s;
        }
        .sidebar-nav a:hover { background: rgba(255,255,255,.06); color: var(--ivory); }
        .sidebar-nav a.active { background: var(--green-mid); color: var(--ivory); }
        .sidebar-nav svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-foot { padding: 1rem .75rem 1.25rem; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-foot .user { padding: .5rem .75rem 1rem; }
        .sidebar-foot .user .who { font-size: .85rem; font-weight: 600; color: var(--ivory); }
        .sidebar-foot .user .email { font-size: .75rem; color: rgba(232,243,218,.55); }
        .btn-logout {
            display: flex; align-items: center; justify-content: center; gap: .5rem; width: 100%;
            padding: .6rem; border: 1px solid rgba(255,255,255,.15); border-radius: var(--radius-sm);
            background: transparent; color: var(--sage-pale); font-family: inherit; font-size: .82rem; font-weight: 600;
            cursor: pointer; transition: background .15s;
        }
        .btn-logout:hover { background: rgba(255,255,255,.08); }

        /* ── MAIN ─────────────────────────────── */
        .main { flex: 1; min-width: 0; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem 2rem; background: var(--ivory); border-bottom: 1.5px solid var(--border);
        }
        .topbar h1 { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; }
        .topbar .subtitle { font-size: .85rem; color: var(--mid); margin-top: .15rem; }
        .content { padding: 2rem; max-width: 1200px; }

        .alert {
            padding: .85rem 1.1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem;
            font-size: .88rem; font-weight: 500; display: flex; align-items: center; gap: .6rem;
        }
        .alert-success { background: var(--sage-pale); color: var(--forest); border: 1px solid var(--sage); }
        .alert-error { background: var(--danger-soft); color: var(--danger); border: 1px solid rgba(180,65,58,.25); }

        .card { background: var(--ivory); border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }

        .btn {
            display: inline-flex; align-items: center; gap: .5rem; font-family: inherit;
            font-size: .85rem; font-weight: 600; padding: .6rem 1.15rem; border-radius: var(--radius-sm);
            border: none; cursor: pointer; text-decoration: none; transition: all .15s;
        }
        .btn-primary { background: var(--green-main); color: var(--ivory); }
        .btn-primary:hover { background: var(--forest); }
        .btn-outline { background: transparent; color: var(--dark); border: 1.5px solid var(--border); }
        .btn-outline:hover { border-color: var(--green-main); color: var(--green-main); }
        .btn-danger { background: var(--danger-soft); color: var(--danger); }
        .btn-danger:hover { background: var(--danger); color: var(--ivory); }
        .btn-sm { padding: .4rem .8rem; font-size: .78rem; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .85rem 1.1rem; text-align: left; font-size: .875rem; border-bottom: 1px solid var(--border); }
        th { font-size: .72rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--mid); background: var(--sage-pale); }
        tbody tr:hover { background: rgba(94,143,62,.04); }
        td.actions { display: flex; gap: .5rem; }

        .badge { display: inline-block; padding: .25rem .65rem; border-radius: 50px; font-size: .7rem; font-weight: 700; }
        .badge-owner { background: var(--gold); color: var(--forest); }
        .badge-pegawai { background: var(--sage); color: var(--forest); }

        .empty { text-align: center; padding: 3.5rem 1.5rem; color: var(--mid); }
        .empty svg { width: 44px; height: 44px; margin: 0 auto 1rem; color: var(--sage); }

        .thumb { width: 44px; height: 44px; border-radius: var(--radius-sm); object-fit: cover; background: var(--sage-pale); }

        .form-card { max-width: 640px; padding: 2rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: .82rem; font-weight: 600; margin-bottom: .4rem; color: var(--dark); }
        .form-group .hint { font-size: .76rem; color: var(--mid); margin-top: .35rem; }
        .form-control {
            width: 100%; padding: .65rem .9rem; border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            font-family: inherit; font-size: .9rem; color: var(--dark); background: var(--ivory);
        }
        .form-control:focus { outline: none; border-color: var(--green-main); }
        textarea.form-control { resize: vertical; min-height: 110px; }
        .form-error { color: var(--danger); font-size: .78rem; margin-top: .35rem; }
        .form-actions { display: flex; gap: .75rem; margin-top: 1.75rem; }
        .current-img { display: flex; align-items: center; gap: .75rem; margin-bottom: .75rem; }
        .current-img img { width: 64px; height: 64px; object-fit: cover; border-radius: var(--radius-sm); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1.25rem; margin-bottom: 2rem; }
        .stat-card { padding: 1.5rem; }
        .stat-card .num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--forest); }
        .stat-card .label { font-size: .82rem; color: var(--mid); margin-top: .25rem; }

        @media (max-width: 820px) {
            .sidebar { position: fixed; left: -260px; z-index: 50; transition: left .2s; }
            .content { padding: 1.25rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="name">Artha Wangsa Sentosa</div>
            <span class="role">{{ auth('owner')->check() ? 'Owner' : 'Pegawai' }}</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
                Dashboard
            </a>

            <div class="group-label">Katalog</div>
            <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Produk
            </a>

            @if(auth('owner')->check())
                <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Kategori
                </a>

                <div class="group-label">Manajemen</div>
                <a href="{{ route('admin.pegawai.index') }}" class="{{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-3.13a4 4 0 100-8 4 4 0 000 8zm6 0a4 4 0 100-8"/></svg>
                    Akun Pegawai
                </a>
            @endif

            <div class="group-label">Situs</div>
            <a href="{{ url('/') }}" target="_blank">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Situs
            </a>
        </nav>

        <div class="sidebar-foot">
            <div class="user">
                <div class="who">{{ auth('owner')->check() ? auth('owner')->user()->nama_owner : auth('pegawai')->user()->nama_pegawai }}</div>
                <div class="email">{{ auth('owner')->check() ? auth('owner')->user()->email : auth('pegawai')->user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 5v1a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <div>
                <h1>@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')
                    <div class="subtitle">@yield('subtitle')</div>
                @endif
            </div>
            @hasSection('topbar-action')
                @yield('topbar-action')
            @endif
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
