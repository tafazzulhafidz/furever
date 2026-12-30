<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }

        :root {
            /* Brand */
            --cream:   #FDF6ED;
            --warm:    #F5ECD7;
            --orange:  #E8742A;
            --orange2: #F59340;
            --brown:   #7B3F1A;
            --brown2:  #A0522D;
            --text:    #3D1F0A;
            --muted:   #9C7455;
            --white:   #FFFFFF;
            --shadow:  rgba(123,63,26,0.12);

            /* Sidebar — warm white like animals page */
            --sb-bg:        #FFFFFF;
            --sb-surface:   #FDF6ED;
            --sb-border:    #F5ECD7;
            --sb-text:      #9C7455;
            --sb-text-active: #E8742A;
            --sb-active-bg: #FFF3E0;
            --sb-active-border: #E8742A;
            --sb-width: 256px;

            /* Content area */
            --content-bg: #F8F9FA;
            --card-bg:    #FFFFFF;
            --border:     #EDEDED;

            /* Status colors */
            --green:   #2E7D32;
            --green-bg:#E8F5E9;
            --yellow:  #F57F17;
            --yellow-bg:#FFF8E1;
            --purple:  #6A1B9A;
            --purple-bg:#F3E5F5;
            --red:     #C62828;
            --red-bg:  #FFEBEE;
            --blue:    #1565C0;
            --blue-bg: #E3F2FD;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--content-bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: var(--sb-width);
            background: var(--sb-bg);
            border-right: 2px solid var(--sb-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Logo area */
        .sb-logo {
            padding: 24px 20px 20px;
            border-bottom: 2px solid var(--warm);
            flex-shrink: 0;
        }

        .sb-logo a {
            font-family: 'Fredoka One', cursive;
            font-size: 1.7rem;
            color: var(--orange);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0;
        }

        .sb-logo a span { color: var(--brown); }

        .sb-logo-sub {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        /* Admin badge */
        .sb-admin-badge {
            margin: 16px 20px;
            background: #FFF3E0;
            border: 1.5px solid #F59340;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sb-admin-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--orange);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .sb-admin-name {
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--brown);
            line-height: 1.2;
        }

        .sb-admin-role {
            font-size: 0.7rem;
            color: var(--orange);
            font-weight: 700;
        }

        /* Nav groups */
        .sb-nav { flex: 1; padding: 8px 0; }

        .sb-group-label {
            font-size: 0.62rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            padding: 18px 20px 6px;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--sb-text);
            text-decoration: none;
            transition: all .18s;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sb-link:hover {
            background: var(--warm);
            color: var(--orange);
        }

        .sb-link.active {
            background: var(--sb-active-bg);
            border-left-color: var(--sb-active-border);
            color: var(--sb-text-active);
        }

        .sb-icon { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }

        .sb-badge {
            margin-left: auto;
            background: var(--orange);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 50px;
        }

        .sb-badge.yellow { background: var(--yellow); }
        .sb-badge.muted  { background: var(--warm); color: var(--muted); }

        /* Sidebar bottom */
        .sb-bottom {
            padding: 16px 20px;
            border-top: 2px solid var(--warm);
            flex-shrink: 0;
        }

        .sb-bottom form button, .sb-bottom a {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--muted);
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px 0;
            text-decoration: none;
            transition: color .18s;
            width: 100%;
        }

        .sb-bottom form button:hover, .sb-bottom a:hover { color: var(--orange); }

        /* ═══════════════════════════════════════
           MAIN CONTENT
        ═══════════════════════════════════════ */
        .main {
            margin-left: var(--sb-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top bar */
        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.4rem;
            color: var(--text);
        }

        .topbar-title span {
            font-family: 'Nunito', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
            margin-left: 8px;
        }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .topbar-time {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--muted);
        }

        .topbar-view-site {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--orange);
            text-decoration: none;
            background: #FFF3E0;
            padding: 6px 14px;
            border-radius: 50px;
            border: 1.5px solid var(--orange2);
            transition: background .18s;
        }

        .topbar-view-site:hover { background: var(--warm); }

        /* Page content */
        .content { padding: 32px; flex: 1; }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 18px;
            padding: 22px 24px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: attr(data-icon);
            position: absolute;
            right: 16px;
            bottom: 8px;
            font-size: 3.2rem;
            opacity: .07;
            pointer-events: none;
        }

        .stat-label {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stat-value {
            font-family: 'Fredoka One', cursive;
            font-size: 2.2rem;
            color: var(--text);
            line-height: 1;
            margin-bottom: 8px;
        }

        .stat-value.orange { color: var(--orange); }
        .stat-value.green  { color: var(--green); }
        .stat-value.purple { color: var(--purple); }
        .stat-value.blue   { color: var(--blue); }

        .stat-delta {
            font-size: 0.78rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-delta.up   { color: var(--green); }
        .stat-delta.down { color: var(--red); }
        .stat-delta.neutral { color: var(--muted); }

        /* ── GRID 2 COL ── */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 28px;
        }

        .grid-3-1 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 28px;
        }

        /* ── PANELS ── */
        .panel {
            background: var(--card-bg);
            border-radius: 18px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .panel-header {
            padding: 18px 24px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.05rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-action {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--orange);
            text-decoration: none;
            transition: color .18s;
        }

        .panel-action:hover { color: var(--brown); }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; }

        .data-table th {
            text-align: left;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            padding: 12px 20px;
            background: #FAFAFA;
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 13px 20px;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text);
            border-bottom: 1px solid #F5F5F5;
            vertical-align: middle;
        }

        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #FAFAFA; }

        .animal-row-img {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: var(--warm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            overflow: hidden;
            flex-shrink: 0;
        }

        .animal-row-img img { width: 100%; height: 100%; object-fit: cover; }

        .animal-row-info { display: flex; align-items: center; gap: 12px; }
        .animal-row-name { font-weight: 800; font-size: 0.9rem; }
        .animal-row-meta { font-size: 0.75rem; color: var(--muted); font-weight: 600; }

        /* Pill badges */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 50px;
        }

        .pill.available  { background: var(--green-bg);  color: var(--green); }
        .pill.pending    { background: var(--yellow-bg); color: var(--yellow); }
        .pill.adopted    { background: var(--purple-bg); color: var(--purple); }
        .pill.rejected   { background: var(--red-bg);    color: var(--red); }
        .pill.approved   { background: var(--green-bg);  color: var(--green); }
        .pill.admin      { background: var(--blue-bg);   color: var(--blue); }
        .pill.user       { background: #F5F5F5; color: #666; }

        /* Action buttons */
        .btn-xs {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.75rem;
            font-weight: 800;
            padding: 5px 11px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
        }

        .btn-xs.primary { background: var(--orange); color: var(--white); }
        .btn-xs.primary:hover { background: var(--brown); }
        .btn-xs.outline { background: transparent; color: var(--brown2); border: 1.5px solid var(--border); }
        .btn-xs.outline:hover { border-color: var(--orange); color: var(--orange); }
        .btn-xs.danger  { background: var(--red-bg); color: var(--red); }
        .btn-xs.danger:hover  { background: var(--red); color: white; }
        .btn-xs.success { background: var(--green-bg); color: var(--green); }
        .btn-xs.success:hover { background: var(--green); color: white; }

        .action-group { display: flex; gap: 6px; align-items: center; }

        /* ── QUICK ADD BUTTON ── */
        .fab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--orange);
            color: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.88rem;
            padding: 9px 18px;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background .2s, transform .15s;
        }

        .fab:hover { background: var(--brown); transform: translateY(-1px); }

        /* ── RECENT ADOPSI PANEL ── */
        .adopt-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid #F5F5F5;
            transition: background .15s;
        }

        .adopt-row:last-child { border-bottom: none; }
        .adopt-row:hover { background: #FAFAFA; }

        .adopt-row-icon {
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .adopt-row-icon.pending  { background: var(--yellow-bg); }
        .adopt-row-icon.approved { background: var(--green-bg); }
        .adopt-row-icon.rejected { background: var(--red-bg); }

        .adopt-row-info { flex: 1; min-width: 0; }
        .adopt-row-name { font-weight: 800; font-size: 0.88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .adopt-row-meta { font-size: 0.75rem; color: var(--muted); font-weight: 600; }
        .adopt-row-time { font-size: 0.72rem; color: var(--muted); font-weight: 600; flex-shrink: 0; }

        /* ── QUICK STATS MINI ── */
        .mini-stats { padding: 16px 20px; display: flex; flex-direction: column; gap: 14px; }

        .mini-stat-row { display: flex; align-items: center; gap: 12px; }

        .mini-stat-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .mini-stat-label { font-size: 0.8rem; font-weight: 700; color: var(--muted); flex: 1; }
        .mini-stat-val { font-family: 'Fredoka One', cursive; font-size: 1.2rem; color: var(--text); }

        /* Progress bar */
        .prog-bar {
            height: 5px;
            background: #F0F0F0;
            border-radius: 50px;
            margin-top: 4px;
            overflow: hidden;
        }

        .prog-bar-fill {
            height: 100%;
            border-radius: 50px;
            background: var(--orange);
        }

        /* ── EMPTY STATE ── */
        .empty-row td {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
            font-weight: 700;
            font-size: 0.88rem;
        }

        /* ── ALERT BANNER ── */
        .alert {
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert.warning { background: var(--yellow-bg); color: var(--yellow); border: 1px solid #FFE082; }
        .alert.success { background: var(--green-bg);  color: var(--green);  border: 1px solid #A5D6A7; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 900px)  { .grid-2, .grid-3-1 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════════
     SIDEBAR
═══════════════════════════════════════ -->
<aside class="sidebar">

    <!-- Logo -->
    <div class="sb-logo">
        <a href="{{ route('home') }}">Fur<span>ever</span> 🐾</a>
        <div class="sb-logo-sub">Admin Panel</div>
    </div>

    <!-- Admin info -->
    <div class="sb-admin-badge">
        <div class="sb-admin-avatar">👤</div>
        <div>
            <div class="sb-admin-name">{{ auth()->user()->name }}</div>
            <div class="sb-admin-role">⚡ Super Admin</div>
        </div>
    </div>

    <!-- Navigation -->
    <!-- Navigation -->
    <nav class="sb-nav">

        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link active">
             Dashboard
        </a>

        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Kelola Data</div>
        <a href="{{ route('admin.animals.index') }}" class="sb-link">
            Hewan
        </a>
        <a href="{{ route('admin.adoptions.index') }}" class="sb-link">
            Pengajuan Adopsi
        </a>
        <a href="{{ route('admin.users.index') }}" class="sb-link">
            Pengguna
        </a>

        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Keuangan</div>
        <a href="#" class="sb-link">
            Donasi Masuk
            <span class="sb-badge muted">Soon</span>
        </a>
        <a href="{{ route('admin.laporan') }}" class="sb-link">Laporan</a>

        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Sistem</div>
        <a href="{{ route('profile.edit') }}" class="sb-link">
            Pengaturan
        </a>
        <a href="{{ route('home') }}" class="sb-link">
            Lihat Website
        </a>

    </nav>

    <!-- Logout -->
    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <span>🚪</span> Keluar
            </button>
        </form>
    </div>

</aside>

<!-- ═══════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════ -->
<div class="main">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-title">
            Dashboard
            <span>Selamat datang kembali, {{ auth()->user()->name }}!</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-time" id="clock"></span>
            <a href="{{ route('animals.index') }}" class="topbar-view-site">🌐 Lihat Website</a>
            <a href="{{ route('admin.animals.create') }}" class="fab">+ Tambah Hewan</a>
        </div>
    </header>

    <div class="content">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>
        @endif

        <!-- ── STAT CARDS ── -->
        <div class="stats-grid">

            <div class="stat-card" data-icon="🐾">
                <div class="stat-label">Total Hewan</div>
                <div class="stat-value orange">{{ \App\Models\Animal::count() }}</div>
                <div class="stat-delta up">
                    {{ \App\Models\Animal::where('status','available')->count() }} tersedia
                </div>
            </div>

            <div class="stat-card" data-icon="📋">
                <div class="stat-label">Total Adopsi</div>
                <div class="stat-value green">{{ \App\Models\Adoption::count() ?? 0 }}</div>
                <div class="stat-delta yellow">
                    {{ \App\Models\Adoption::where('status','pending')->count() ?? 0 }} menunggu
                </div>
            </div>

            <div class="stat-card" data-icon="👥">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value blue">{{ \App\Models\User::where('is_admin', false)->count() }}</div>
                <div class="stat-delta neutral">
                    {{ \App\Models\User::whereDate('created_at', today())->count() }} baru hari ini
                </div>
            </div>

            <div class="stat-card" data-icon="✅">
                <div class="stat-label">Adopsi Berhasil</div>
                <div class="stat-value purple">{{ \App\Models\Adoption::where('status','approved')->count() ?? 0 }}</div>
                <div class="stat-delta up">
                    {{ \App\Models\Adoption::where('status','approved')->whereMonth('updated_at', now()->month)->count() ?? 0 }} bulan ini
                </div>
            </div>

        </div>

        <!-- ── HEWAN TERBARU + ADOPSI PENDING ── -->
        <div class="grid-3-1">

            <!-- Tabel hewan terbaru -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Hewan Terbaru</div>
                    <a href="{{ route('admin.animals.index') }}" class="panel-action">Lihat semua</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Hewan</th>
                            <th>Jenis</th>
                            <th>Umur</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Animal::latest()->take(6)->get() as $animal)
                        <tr>
                            <td>
                                <div class="animal-row-info">
                                    <div class="animal-row-img">
                                        @if($animal->photo)
                                            <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                                        @else
                                            {{ match(strtolower($animal->species ?? '')) {
                                                'kucing' => '🐱', 'anjing' => '🐕',
                                                'kelinci' => '🐰', 'burung' => '🦜',
                                                default => '🐾'
                                            } }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="animal-row-name">{{ $animal->name }}</div>
                                        <div class="animal-row-meta">{{ $animal->breed ?? $animal->species }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ ucfirst($animal->species ?? '-') }}</td>
                            <td>{{ $animal->age ?? '-' }} thn</td>
                            <td>
                                <span class="pill {{ $animal->status ?? 'available' }}">
                                    {{ match($animal->status ?? 'available') {
                                        'available' => 'Tersedia',
                                        'pending'   => 'Diproses',
                                        'adopted'   => 'Diadopsi',
                                        default     => 'Tersedia'
                                    } }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.animals.edit', $animal->id) }}" class="btn-xs outline">✏️ Edit</a>
                                    <form action="{{ route('admin.animals.destroy', $animal->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus {{ $animal->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-xs danger">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="5">🐾 Belum ada hewan. <a href="{{ route('admin.animals.create') }}" style="color:var(--orange)">Tambah sekarang</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Panel kanan — adopsi pending -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Perlu Diproses</div>
                    <a href="#" class="panel-action">Lihat Semua</a>
                </div>

                @php
                    $pendings = \App\Models\Adoption::with(['user','animal'])
                        ->where('status','pending')
                        ->latest()->take(5)->get();
                @endphp

                @forelse($pendings as $adoption)
                <div class="adopt-row">
                    <div class="adopt-row-icon pending">⏳</div>
                    <div class="adopt-row-info">
                        <div class="adopt-row-name">{{ $adoption->user->name ?? 'User' }}</div>
                        <div class="adopt-row-meta">{{ $adoption->animal->name ?? 'Hewan' }}</div>
                    </div>
                    <div class="adopt-row-time">{{ $adoption->created_at->diffForHumans() }}</div>
                </div>
                @empty
                <div style="padding:28px 20px; text-align:center; color:var(--muted); font-size:.85rem; font-weight:700;">
                    ✅ Tidak ada pengajuan pending
                </div>
                @endforelse

            </div>
        </div>

        <!-- ── PENGGUNA TERBARU + RINGKASAN ── -->
        <div class="grid-2">

            <!-- Pengguna terbaru -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Pengguna Terbaru</div>
                    <a href="{{ route('admin.users.index') }}" class="panel-action">Lihat semua</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\User::latest()->take(5)->get() as $user)
                        <tr>
                            <td style="font-weight:800">{{ $user->name }}</td>
                            <td style="color:var(--muted)">{{ $user->email }}</td>
                            <td>
                                <span class="pill {{ $user->is_admin ? 'admin' : 'user' }}">
                                    {{ $user->is_admin ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td style="color:var(--muted); font-size:.8rem">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="4">Belum ada pengguna</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan status hewan -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Ringkasan Hewan</div>
                </div>
                <div class="panel">
            
                <div class="mini-stats">
                    @php
                        // Ambil total semua hewan buat ngitung persentase progress bar
                        $totalAnimals = \App\Models\Animal::count() ?: 1; 
                    @endphp

                    @forelse($speciesCounts as $stat)
                        @php
                            // Nentuin emoji otomatis berdasarkan nama spesies
                            $emoji = match(strtolower($stat->species)) {
                                'kucing' => '🐱',
                                'anjing' => '🐕',
                                'kelinci' => '🐰',
                                'burung' => '🦜',
                                default => '🐾'
                            };

                            // Bikin warna progress bar selang-seling biar cakep
                            $colors = ['--orange', '--green', '--blue', '--purple', '--yellow'];
                            $color = $colors[$loop->index % count($colors)];
                        @endphp

                        <div class="mini-stat-row">
                            <div class="mini-stat-icon" style="background:var(--warm)">{{ $emoji }}</div>
                            <div style="flex:1">
                                <div class="mini-stat-label" style="display:flex; justify-content:space-between;">
                                    <span>{{ ucfirst($stat->species ?: 'Lainnya') }}</span>
                                    <span style="font-weight:900; color:var(--text)">{{ $stat->total }}</span>
                                </div>
                                <div class="prog-bar">
                                    <div class="prog-bar-fill" style="width:{{ round(($stat->total / $totalAnimals) * 100) }}%; background:var({{ $color }})"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center; color:var(--muted); font-size:0.85rem; padding: 20px;">
                            Belum ada data kategori hewan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script>
    // Live clock
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleString('id-ID', {
            weekday: 'short', day: 'numeric', month: 'short',
            hour: '2-digit', minute: '2-digit'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>

</body>
</html>