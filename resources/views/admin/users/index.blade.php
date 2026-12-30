<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna — Furever Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }

        :root {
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

            --sb-bg:           #FFFFFF;
            --sb-border:       #F5ECD7;
            --sb-active-bg:    #FFF3E0;
            --sb-active-border:#E8742A;
            --sb-width:        256px;

            --content-bg: #F8F9FA;
            --card-bg:    #FFFFFF;
            --border:     #EDEDED;

            --green:   #2E7D32; --green-bg:  #E8F5E9;
            --yellow:  #F57F17; --yellow-bg: #FFF8E1;
            --purple:  #6A1B9A; --purple-bg: #F3E5F5;
            --red:     #C62828; --red-bg:    #FFEBEE;
            --blue:    #1565C0; --blue-bg:   #E3F2FD;
            --teal:    #00695C; --teal-bg:   #E0F2F1;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--content-bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════ */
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

        .sb-admin-badge {
            margin: 16px 20px;
            background: #FFF3E0;
            border: 1.5px solid var(--orange2);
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
        .sb-admin-name { font-size: 0.85rem; font-weight: 800; color: var(--brown); line-height: 1.2; }
        .sb-admin-role { font-size: 0.7rem; color: var(--orange); font-weight: 700; }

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
            color: var(--muted);
            text-decoration: none;
            transition: all .18s;
            border-left: 3px solid transparent;
        }
        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: var(--sb-active-bg); border-left-color: var(--sb-active-border); color: var(--orange); }

        .sb-badge {
            margin-left: auto;
            background: var(--orange);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 50px;
        }
        .sb-badge.muted { background: var(--warm); color: var(--muted); }

        .sb-bottom {
            padding: 16px 20px;
            border-top: 2px solid var(--warm);
            flex-shrink: 0;
        }
        .sb-bottom form button, .sb-bottom a {
            display: flex; align-items: center; gap: 8px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.85rem; font-weight: 700;
            color: var(--muted); background: none; border: none;
            cursor: pointer; padding: 8px 0; text-decoration: none;
            transition: color .18s; width: 100%;
        }
        .sb-bottom form button:hover, .sb-bottom a:hover { color: var(--orange); }

        /* ═══════════════════════════════════
           MAIN
        ═══════════════════════════════════ */
        .main {
            margin-left: var(--sb-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0; z-index: 40;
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
        .topbar-right { display: flex; align-items: center; gap: 12px; }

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
            right: 16px; bottom: 8px;
            font-size: 3.2rem;
            opacity: .07;
            pointer-events: none;
        }
        .stat-label {
            font-size: 0.75rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px;
            color: var(--muted); margin-bottom: 8px;
        }
        .stat-value {
            font-family: 'Fredoka One', cursive;
            font-size: 2.2rem; color: var(--text);
            line-height: 1; margin-bottom: 8px;
        }
        .stat-value.orange { color: var(--orange); }
        .stat-value.green  { color: var(--green); }
        .stat-value.blue   { color: var(--blue); }
        .stat-value.red    { color: var(--red); }
        .stat-delta {
            font-size: 0.78rem; font-weight: 700;
            display: flex; align-items: center; gap: 4px;
            color: var(--muted);
        }

        /* ── PANEL / TABLE ── */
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
            flex-wrap: wrap;
            gap: 12px;
        }
        .panel-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.1rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* toolbar in panel */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #F8F9FA;
            border: 1.5px solid var(--border);
            border-radius: 50px;
            padding: 8px 16px;
            min-width: 260px;
            transition: border-color .2s;
        }
        .search-wrap:focus-within { border-color: var(--orange2); }
        .search-wrap input {
            border: none; background: transparent;
            font-family: 'Nunito', sans-serif;
            font-size: 0.88rem; font-weight: 600;
            color: var(--text); outline: none; width: 100%;
        }
        .search-wrap input::placeholder { color: var(--muted); }

        .filter-select {
            font-family: 'Nunito', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text);
            background: #F8F9FA;
            border: 1.5px solid var(--border);
            border-radius: 50px;
            padding: 8px 14px;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }
        .filter-select:focus { border-color: var(--orange2); }

        /* ── DATA TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left;
            font-size: 0.7rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px;
            color: var(--muted);
            padding: 12px 20px;
            background: #FAFAFA;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 14px 20px;
            font-size: 0.88rem; font-weight: 600;
            color: var(--text);
            border-bottom: 1px solid #F5F5F5;
            vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #FAFAFA; }

        /* user cell */
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: var(--warm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; font-weight: 800; color: var(--brown);
            flex-shrink: 0;
            overflow: hidden;
        }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .user-name { font-weight: 800; font-size: 0.9rem; }
        .user-id   { font-size: 0.75rem; color: var(--orange); font-weight: 700; margin-top: 1px; }

        /* pills */
        .pill {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 0.72rem; font-weight: 800;
            padding: 4px 11px; border-radius: 50px;
        }
        .pill.admin   { background: var(--blue-bg);   color: var(--blue); }
        .pill.user    { background: var(--teal-bg);   color: var(--teal); }
        .pill.active  { background: var(--green-bg);  color: var(--green); }
        .pill.inactive{ background: var(--red-bg);    color: var(--red); }

        /* action buttons */
        .btn-xs {
            display: inline-flex; align-items: center; gap: 4px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.75rem; font-weight: 800;
            padding: 5px 11px; border-radius: 8px;
            border: none; cursor: pointer;
            text-decoration: none; transition: all .15s;
        }
        .btn-xs.outline { background: transparent; color: var(--brown2); border: 1.5px solid var(--border); }
        .btn-xs.outline:hover { border-color: var(--orange); color: var(--orange); }
        .btn-xs.danger  { background: var(--red-bg); color: var(--red); }
        .btn-xs.danger:hover  { background: var(--red); color: white; }

        .action-group { display: flex; gap: 6px; align-items: center; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 12px;
        }
        .pagination-info { font-size: 0.82rem; font-weight: 700; color: var(--muted); }
        .pagination-links { display: flex; align-items: center; gap: 4px; }
        .page-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px;
            border-radius: 8px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-size: 0.82rem; font-weight: 800;
            color: var(--text); cursor: pointer;
            text-decoration: none; transition: all .15s;
        }
        .page-btn:hover { border-color: var(--orange); color: var(--orange); }
        .page-btn.active { background: var(--orange); border-color: var(--orange); color: white; }
        .page-btn:disabled, .page-btn.disabled { opacity: .4; cursor: not-allowed; pointer-events: none; }

        /* ── FLASH / ALERT ── */
        .alert {
            padding: 12px 18px; border-radius: 12px;
            font-size: 0.85rem; font-weight: 700;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px;
        }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .alert.danger  { background: var(--red-bg);   color: var(--red);   border: 1px solid #EF9A9A; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }
        .empty-state .empty-icon { font-size: 3rem; margin-bottom: 12px; }
        .empty-state p { font-weight: 700; font-size: 0.95rem; }

        /* ── MODAL ── */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(61,31,10,.5);
            z-index: 200;
            align-items: center; justify-content: center;
            backdrop-filter: blur(2px);
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: var(--white);
            border-radius: 20px;
            padding: 32px;
            width: 460px; max-width: 95vw;
            box-shadow: 0 24px 60px rgba(0,0,0,.18);
            animation: modalIn .2s ease;
        }
        @keyframes modalIn { from { transform: translateY(16px); opacity: 0; } to { transform: none; opacity: 1; } }
        .modal h2 {
            font-family: 'Fredoka One', cursive;
            font-size: 1.4rem; color: var(--text);
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 0.8rem; font-weight: 800;
            color: var(--muted);
            text-transform: uppercase; letter-spacing: .5px;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--border); border-radius: 10px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.9rem; font-weight: 600;
            color: var(--text); outline: none;
            transition: border-color .2s; background: #FAFAFA;
        }
        .form-control:focus { border-color: var(--orange2); background: var(--white); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }
        .btn-modal-cancel {
            padding: 10px 20px; border-radius: 50px;
            border: 1.5px solid var(--border); background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-size: 0.88rem; font-weight: 800;
            cursor: pointer; color: var(--muted);
            transition: all .15s;
        }
        .btn-modal-cancel:hover { border-color: var(--muted); }
        .modal-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }

        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 900px)  { .toolbar { flex-direction: column; align-items: stretch; } .search-wrap { min-width: unset; } }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════
     SIDEBAR
═══════════════════════════════════ -->
<aside class="sidebar">

    <div class="sb-logo">
        <a href="{{ route('home') }}">Fur<span>ever</span> 🐾</a>
        <div class="sb-logo-sub">Admin Panel</div>
    </div>

    <div class="sb-admin-badge">
        <div class="sb-admin-avatar">👤</div>
        <div>
            <div class="sb-admin-name">{{ auth()->user()->name }}</div>
            <div class="sb-admin-role">⚡ Super Admin</div>
        </div>
    </div>

    <nav class="sb-nav">
    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="sb-link">Dashboard</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Kelola Data</div>
    <a href="{{ route('admin.animals.index') }}" class="sb-link">Hewan</a>
    <a href="{{ route('admin.adoptions.index') }}" class="sb-link">Pengajuan Adopsi</a>
    <a href="{{ route('admin.users.index') }}" class="sb-link active">Pengguna</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Keuangan</div>
    <a href="#" class="sb-link">Donasi Masuk <span class="sb-badge muted">Soon</span></a>
    <a href="{{ route('admin.laporan') }}" class="sb-link">Laporan</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Sistem</div>
    <a href="{{ route('profile.edit') }}" class="sb-link">Pengaturan</a>
    <a href="{{ route('home') }}" class="sb-link">Lihat Website</a>
</nav>

    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Keluar</button>
        </form>
    </div>

</aside>

<!-- ═══════════════════════════════════
     MAIN
═══════════════════════════════════ -->
<div class="main">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-title">
            Kelola Pengguna
            <span>{{ $users->total() }} pengguna terdaftar</span>
        </div>
        <div class="topbar-right">
            <button class="fab" onclick="document.getElementById('modalTambah').classList.add('open')">
                + Tambah Pengguna
            </button>
        </div>
    </header>

    <div class="content">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert danger">✕ {{ session('error') }}</div>
        @endif

        <!-- ── STAT CARDS ── -->
        <div class="stats-grid">
            <div class="stat-card" data-icon="👥">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value orange">{{ $users->total() }}</div>
                <div class="stat-delta">semua pengguna terdaftar</div>
            </div>
            <div class="stat-card" data-icon="✅">
                <div class="stat-label">Pengguna Aktif</div>
                <div class="stat-value green">{{ \App\Models\User::where('is_admin', false)->count() }}</div>
                <div class="stat-delta">non-admin</div>
            </div>
            <div class="stat-card" data-icon="📅">
                <div class="stat-label">Bergabung Bulan Ini</div>
                <div class="stat-value blue">{{ \App\Models\User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() }}</div>
                <div class="stat-delta">{{ now()->translatedFormat('F Y') }}</div>
            </div>
            <div class="stat-card" data-icon="⚡">
                <div class="stat-label">Admin</div>
                <div class="stat-value red">{{ \App\Models\User::where('is_admin', true)->count() }}</div>
                <div class="stat-delta">akun administrator</div>
            </div>
        </div>

        <!-- ── TABLE PANEL ── -->
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Daftar Pengguna</div>
                <div class="toolbar">
                    <div class="search-wrap">
                        
                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Cari nama atau email..."
                            oninput="filterRows()"
                        />
                    </div>
                    <select class="filter-select" id="filterRole" onchange="filterRows()">
                        <option value="">Semua Peran</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @forelse($users as $user)
                    <tr data-search="{{ strtolower($user->name . ' ' . $user->email) }}"
                        data-role="{{ $user->is_admin ? 'admin' : 'user' }}">
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-id">ID: USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--muted)">{{ $user->email }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="pill admin">Admin</span>
                            @else
                                <span class="pill user">User</span>
                            @endif
                        </td>
                        <td style="color:var(--muted); font-size:.82rem">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div class="action-group">
                                {{-- Toggle admin role --}}
                               {{-- Form Toggle Admin Role --}}
{{-- Form Toggle Admin Role --}}
<form method="POST" action="{{ route('admin.users.toggle', $user->id) }}" style="margin: 0;">
    @csrf @method('PATCH')
    
    <button type="submit" class="btn-xs outline" 
        style="width: 75px; display: inline-flex; justify-content: center; align-items: center; padding-left: 0; padding-right: 0; text-align: center;"
        title="{{ $user->is_admin ? 'Jadikan User' : 'Jadikan Admin' }}">
        {{ $user->is_admin ? 'User' : 'Admin' }}
    </button>
    
</form>
                                {{-- Hapus --}}
                                @if(auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                      onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-xs danger">🗑</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">👥</div>
                                <p>Belum ada pengguna terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            @if($users->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
                </div>
                <div class="pagination-links">
                    {{-- Prev --}}
                    @if($users->onFirstPage())
                        <span class="page-btn disabled">‹</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="page-btn">‹</a>
                    @endif

                    {{-- Page numbers --}}
                    @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        @if($page == $users->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @elseif($page == 1 || $page == $users->lastPage() || abs($page - $users->currentPage()) <= 1)
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @elseif(abs($page - $users->currentPage()) == 2)
                            <span class="page-btn disabled" style="border:none">…</span>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="page-btn">›</a>
                    @else
                        <span class="page-btn disabled">›</span>
                    @endif
                </div>
            </div>
            @endif

        </div>{{-- /panel --}}

    </div>{{-- /content --}}
</div>{{-- /main --}}

<!-- ═══════════════════════════════════
     MODAL TAMBAH PENGGUNA
═══════════════════════════════════ -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal">
        <h2>Tambah Pengguna</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required />
                </div>
                <div class="form-group">
                    <label>Peran</label>
                    <select name="is_admin" class="form-control">
                        <option value="0">👤 User</option>
                        <option value="1">⚡ Admin</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required />
            </div>
            <hr class="modal-divider">
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required />
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required />
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-cancel"
                    onclick="document.getElementById('modalTambah').classList.remove('open')">
                    Batal
                </button>
                <button type="submit" class="fab" style="border-radius:10px; padding:10px 20px">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Close modal on overlay click
    document.getElementById('modalTambah').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });

    // Client-side filter (search + role)
    function filterRows() {
        const q    = document.getElementById('searchInput').value.toLowerCase();
        const role = document.getElementById('filterRole').value;
        document.querySelectorAll('#userTableBody tr').forEach(row => {
            const matchQ    = !q    || (row.dataset.search || '').includes(q);
            const matchRole = !role || row.dataset.role === role;
            row.style.display = (matchQ && matchRole) ? '' : 'none';
        });
    }

    // Auto-open modal if there are validation errors
    @if($errors->any())
        document.getElementById('modalTambah').classList.add('open');
    @endif
</script>

</body>
</html>