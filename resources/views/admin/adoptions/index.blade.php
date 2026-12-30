<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Adopsi — Furever Admin</title>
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
            --shadow:  rgba(123,63,26,0.10);
            --sb-width: 256px;
            --border:  #EDEDED;
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
            --red:     #C62828; --red-bg:   #FFEBEE;
            --purple:  #6A1B9A; --purple-bg:#F3E5F5;
        }

        body { font-family: 'Nunito', sans-serif; background: #F8F9FA; color: var(--text); display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 24px 20px 20px; border-bottom: 2px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.7rem; color: var(--orange); text-decoration: none; display: flex; align-items: center; gap: 0; }
        .sb-logo a span { color: var(--brown); }
        .sb-logo-sub { font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }
        .sb-admin-badge { margin: 16px 20px; background: #FFF3E0; border: 1.5px solid var(--orange2); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .sb-admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; color: white; font-weight: 800; }
        .sb-admin-name { font-size: 0.85rem; font-weight: 800; color: var(--brown); line-height: 1.2; }
        .sb-admin-role { font-size: 0.7rem; color: var(--orange); font-weight: 700; }
        .sb-nav { flex: 1; padding: 8px 0; }
        .sb-group-label { font-size: 0.62rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--muted); padding: 18px 20px 6px; }
        .sb-link { display: flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 0.88rem; font-weight: 700; color: var(--muted); text-decoration: none; transition: all .18s; border-left: 3px solid transparent; }
        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: #FFF3E0; border-left-color: var(--orange); color: var(--orange); }
        .sb-icon { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
        .sb-badge { margin-left: auto; background: var(--orange); color: var(--white); font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 50px; }
        .sb-badge.muted { background: var(--warm); color: var(--muted); }
        .sb-bottom { padding: 16px 20px; border-top: 2px solid var(--warm); }
        .sb-bottom form button { display: flex; align-items: center; gap: 8px; font-family: 'Nunito', sans-serif; font-size: 0.85rem; font-weight: 700; color: var(--muted); background: none; border: none; cursor: pointer; padding: 8px 0; width: 100%; transition: color .18s; }
        .sb-bottom form button:hover { color: var(--orange); }

        /* ── MAIN ── */
        .main { margin-left: var(--sb-width); flex: 1; display: flex; flex-direction: column; }

        /* Topbar */
        .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 72px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .topbar-left h1 { font-family: 'Fredoka One', cursive; font-size: 1.6rem; color: var(--text); margin-bottom: 2px; }
        .topbar-left p { font-size: .82rem; font-weight: 600; color: var(--muted); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .search-wrap { position: relative; }
        .search-wrap input {
            padding: 9px 14px 9px 38px;
            border: 1.5px solid var(--warm); border-radius: 50px;
            font-family: 'Nunito', sans-serif; font-size: .85rem; font-weight: 600;
            color: var(--text); background: #FAFAFA; outline: none; width: 220px;
            transition: border-color .2s;
        }
        .search-wrap input:focus { border-color: var(--orange); background: var(--white); }
        .search-wrap input::placeholder { color: var(--muted); }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: .9rem; color: var(--muted); pointer-events: none; }

        /* ── CONTENT ── */
        .content { padding: 28px 32px; flex: 1; }

        /* ── STAT CARDS ── */
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            border: 1.5px solid var(--border);
            padding: 20px 22px;
            position: relative;
            overflow: hidden;
        }

        .stat-card-label { font-size: .7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 6px; }
        .stat-card-val { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--text); line-height: 1; margin-bottom: 6px; }
        .stat-card-sub { font-size: .75rem; font-weight: 700; display: flex; align-items: center; gap: 4px; }
        .stat-card-sub.up     { color: var(--green); }
        .stat-card-sub.urgent { color: var(--yellow); }
        .stat-card-sub.ok     { color: var(--green); }
        .stat-card-sub.bad    { color: var(--red); }

        .stat-card-icon {
            position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card-icon.orange { background: #FFF3E0; }
        .stat-card-icon.yellow { background: var(--yellow-bg); }
        .stat-card-icon.green  { background: var(--green-bg); }
        .stat-card-icon.red    { background: var(--red-bg); }

        /* ── PANEL ── */
        .panel { background: var(--white); border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }

        /* Tab filter */
        .tab-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap; gap: 12px;
        }

        .tab-group { display: flex; gap: 4px; }

        .tab-btn {
            padding: 8px 20px; border-radius: 50px;
            border: none; cursor: pointer;
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .85rem;
            transition: all .18s;
            background: transparent; color: var(--muted);
        }
        .tab-btn:hover { background: var(--warm); color: var(--brown2); }
        .tab-btn.active { background: var(--orange); color: var(--white); }

        .tab-count { font-size: .78rem; font-weight: 700; color: var(--muted); }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left; font-size: .68rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px; color: var(--muted);
            padding: 12px 20px; background: #FAFAFA;
            border-bottom: 1px solid var(--border); white-space: nowrap;
        }
        .data-table td { padding: 14px 20px; font-size: .88rem; font-weight: 600; color: var(--text); border-bottom: 1px solid #F5F5F5; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #FEFAF6; }

        /* User cell */
        .user-cell { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--warm); display: flex; align-items: center; justify-content: center;
            font-family: 'Fredoka One', cursive; font-size: .9rem; color: var(--brown);
            flex-shrink: 0; overflow: hidden;
        }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .user-name { font-weight: 800; font-size: .9rem; color: var(--brown); }
        .user-email { font-size: .72rem; color: var(--muted); font-weight: 600; }

        /* Animal cell */
        .animal-cell { display: flex; align-items: center; gap: 8px; }
        .animal-thumb {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--warm); display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; overflow: hidden; flex-shrink: 0;
        }
        .animal-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .animal-name { font-weight: 800; font-size: .88rem; color: var(--text); }
        .animal-breed {
            display: inline-block; font-size: .68rem; font-weight: 800;
            padding: 2px 8px; border-radius: 50px;
            background: var(--warm); color: var(--muted);
            margin-left: 4px;
        }

        /* Status pill */
        .pill { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 800; padding: 5px 12px; border-radius: 50px; white-space: nowrap; }
        .pill.pending  { background: var(--yellow-bg); color: var(--yellow); }
        .pill.approved { background: var(--green-bg); color: var(--green); }
        .pill.rejected { background: var(--red-bg); color: var(--red); }

        /* Action buttons */
        .action-group { display: flex; gap: 6px; align-items: center; }

        .btn-detail {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 6px 14px; border-radius: 8px;
            border: 1.5px solid var(--border); background: transparent;
            font-family: 'Nunito', sans-serif; font-size: .75rem; font-weight: 800;
            color: var(--brown2); cursor: pointer; text-decoration: none;
            transition: all .15s;
        }
        .btn-detail:hover { border-color: var(--orange); color: var(--orange); background: #FFF3E0; }

        .btn-status {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 6px 14px; border-radius: 8px;
            border: 1.5px solid var(--orange); background: transparent;
            font-family: 'Nunito', sans-serif; font-size: .75rem; font-weight: 800;
            color: var(--orange); cursor: pointer;
            transition: all .15s;
        }
        .btn-status:hover { background: var(--orange); color: var(--white); }

        /* Date */
        .date-cell { font-size: .82rem; color: var(--text); font-weight: 700; }
        .time-cell { font-size: .72rem; color: var(--muted); font-weight: 600; }

        /* Empty */
        .empty-state { text-align: center; padding: 48px 20px; }
        .empty-state .e-icon { font-size: 3.5rem; margin-bottom: 12px; display: block; }
        .empty-state h3 { font-family: 'Fredoka One', cursive; font-size: 1.3rem; color: var(--brown); margin-bottom: 6px; }
        .empty-state p { font-size: .85rem; font-weight: 600; color: var(--muted); }

        /* Alert */
        .alert { padding: 12px 18px; border-radius: 12px; font-size: .85rem; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .alert.error   { background: var(--red-bg); color: var(--red); border: 1px solid #FFCDD2; }

        /* Pagination */
        .pagination-wrap { padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .pagination-info { font-size: .8rem; font-weight: 700; color: var(--muted); }
        .pagination-links { display: flex; gap: 4px; }
        .page-btn { width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid var(--border); background: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .82rem; color: var(--brown2); cursor: pointer; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all .15s; }
        .page-btn:hover { border-color: var(--orange); color: var(--orange); }
        .page-btn.active { background: var(--orange); border-color: var(--orange); color: var(--white); }
        .page-btn.disabled { opacity: .4; pointer-events: none; }

        /* Modal */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.4); backdrop-filter: blur(4px);
            z-index: 200; display: flex; align-items: center; justify-content: center;
            padding: 20px; opacity: 0; pointer-events: none; transition: opacity .2s;
        }
        .modal-overlay.open { opacity: 1; pointer-events: all; }
        .modal-box {
            background: var(--white); border-radius: 20px;
            width: 100%; max-width: 520px; max-height: 90vh;
            overflow-y: auto; padding: 28px;
            transform: translateY(16px); transition: transform .25s;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
        }
        .modal-overlay.open .modal-box { transform: translateY(0); }
        .modal-title { font-family: 'Fredoka One', cursive; font-size: 1.3rem; color: var(--brown); margin-bottom: 4px; }
        .modal-sub { font-size: .82rem; font-weight: 600; color: var(--muted); margin-bottom: 20px; }
        .modal-section { margin-bottom: 18px; }
        .modal-section-title { font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 8px; }
        .modal-text { font-size: .88rem; font-weight: 600; color: var(--text); line-height: 1.7; background: var(--cream); padding: 12px 14px; border-radius: 10px; }
        .modal-detail-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid var(--warm); font-size: .85rem; }
        .modal-detail-row:last-child { border-bottom: none; }
        .modal-detail-label { color: var(--muted); font-weight: 700; }
        .modal-detail-val { font-weight: 800; color: var(--text); }

        .btn-approve { width: 100%; padding: 12px; background: var(--green); color: #fff; border: none; border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem; cursor: pointer; transition: opacity .2s; margin-bottom: 10px; }
        .btn-approve:hover { opacity: .85; }
        .btn-reject  { width: 100%; padding: 12px; background: var(--red-bg); color: var(--red); border: 2px solid var(--red); border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem; cursor: pointer; transition: all .2s; margin-bottom: 10px; }
        .btn-reject:hover { background: var(--red); color: #fff; }
        .btn-modal-close { width: 100%; padding: 10px; background: transparent; color: var(--muted); border: 2px solid var(--warm); border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .88rem; cursor: pointer; transition: all .18s; }
        .btn-modal-close:hover { border-color: var(--orange); color: var(--orange); }

        .admin-note-input { width: 100%; padding: 10px 13px; border: 2px solid var(--warm); border-radius: 11px; font-family: 'Nunito', sans-serif; font-size: .88rem; font-weight: 600; color: var(--text); outline: none; resize: vertical; min-height: 70px; margin-top: 4px; transition: border-color .2s; }
        .admin-note-input:focus { border-color: var(--orange); }
        .admin-note-input::placeholder { color: var(--muted); }

        @media (max-width: 1200px) { .stats-row { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
    <div class="sb-logo">
        <a href="{{ route('home') }}">Fur<span>ever</span> 🐾</a>
        <div class="sb-logo-sub">Admin Panel</div>
    </div>
    <div class="sb-admin-badge">
        <div class="sb-admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div>
            <div class="sb-admin-name">{{ auth()->user()->name }}</div>
            <div class="sb-admin-role">⚡ Super Admin</div>
        </div>
    </div>
    <nav class="sb-nav">
        
        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link">Dashboard</a>
        
        <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Kelola Data</div>
        <a href="{{ route('admin.animals.index') }}" class="sb-link">
            Hewan
        </a>
        <!-- Ini yang dibikin active 👇 -->
        <a href="{{ route('admin.adoptions.index') }}" class="sb-link active">Pengajuan Adopsi</a>
        <a href="{{ route('admin.users.index') }}" class="sb-link">Pengguna</a>
        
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
            <button type="submit"><span>🚪</span> Keluar</button>
        </form>
    </div>
</aside>

<!-- ═══ MAIN ═══ -->
<div class="main">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <h1>Pengajuan Adopsi</h1>
            <p>Kelola dan tinjau semua permohonan adopsi masuk.</p>
        </div>
        <div class="topbar-right">
            <div class="search-wrap">
                
                <input type="text" id="searchInput" placeholder="Cari nama pemohon..."
                    oninput="filterTable()">
            </div>
        </div>
    </header>

    <div class="content">

        @if(session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">✕ {{ session('error') }}</div>
        @endif

        <!-- Stats -->
        @php
            $total    = \App\Models\Adoption::count();
            $pending  = \App\Models\Adoption::where('status','pending')->count();
            $approved = \App\Models\Adoption::where('status','approved')->count();
            $rejected = \App\Models\Adoption::where('status','rejected')->count();
        @endphp

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-card-label">Total Pengajuan</div>
                <div class="stat-card-val">{{ $total }}</div>
                <div class="stat-card-sub up">Semua waktu</div>
                <div class="stat-card-icon orange">📋</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Perlu Review</div>
                <div class="stat-card-val">{{ $pending }}</div>
                <div class="stat-card-sub urgent">Segera respon</div>
                <div class="stat-card-icon yellow">⏳</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Disetujui</div>
                <div class="stat-card-val">{{ $approved }}</div>
                <div class="stat-card-sub ok">Selesai diproses</div>
                <div class="stat-card-icon green">✅</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Ditolak</div>
                <div class="stat-card-val">{{ $rejected }}</div>
                <div class="stat-card-sub bad">Tidak memenuhi syarat</div>
                <div class="stat-card-icon red">🚫</div>
            </div>
        </div>

        <!-- Table panel -->
        <div class="panel">

            <!-- Tab filter -->
            <div class="tab-row">
                <div class="tab-group">
                    <button class="tab-btn active" onclick="filterStatus('all', this)">Semua</button>
                    <button class="tab-btn" onclick="filterStatus('pending', this)">Menunggu</button>
                    <button class="tab-btn" onclick="filterStatus('approved', this)">Disetujui</button>
                    <button class="tab-btn" onclick="filterStatus('rejected', this)">Ditolak</button>
                </div>
                <span class="tab-count" id="tabCount">
                    Menampilkan <strong>{{ $adoptions->count() }}</strong> dari {{ $adoptions->total() }} pengajuan
                </span>
            </div>

            <!-- Table -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>Hewan Pilihan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="adoptionTable">
                    @forelse($adoptions as $adoption)
                    <tr data-status="{{ $adoption->status }}"
                        data-name="{{ strtolower($adoption->user->name ?? '') }}"
                        data-email="{{ strtolower($adoption->user->email ?? '') }}">

                        <!-- Pemohon -->
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($adoption->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="user-name">{{ $adoption->user->name ?? '-' }}</div>
                                    <div class="user-email">{{ $adoption->user->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Hewan -->
                        <td>
                            <div class="animal-cell">
                                <div class="animal-thumb">
                                    @if($adoption->animal?->photo)
                                        <img src="{{ asset('storage/'.$adoption->animal->photo) }}" alt="">
                                    @else
                                        {{ match(strtolower($adoption->animal?->species ?? '')) {
                                            'kucing'=>'🐱','anjing'=>'🐕','kelinci'=>'🐰','burung'=>'🦜',default=>'🐾'
                                        } }}
                                    @endif
                                </div>
                                <div>
                                    <span class="animal-name">{{ $adoption->animal->name ?? '-' }}</span>
                                    
                                </div>
                            </div>
                        </td>

                        <!-- Tanggal -->
                        <td>
                            <div class="date-cell">{{ $adoption->created_at->format('d M Y') }}</div>
                            <div class="time-cell">{{ $adoption->created_at->format('H:i') }} WIB</div>
                        </td>

                        <!-- Status -->
                        <td>
                            <span class="pill {{ $adoption->status }}">
                                {{ match($adoption->status) {
                                    'pending'  => 'Menunggu Review',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    default    => $adoption->status
                                } }}
                            </span>
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.adoptions.show', $adoption->id) }}" class="btn-detail" style="text-decoration: none;">
    Detail
</a>
                                @if($adoption->status === 'pending')
                                <button class="btn-status"
                                    onclick="openStatus({{ $adoption->id }}, '{{ addslashes($adoption->user->name ?? '-') }}', '{{ addslashes($adoption->animal->name ?? '-') }}')">
                                    Update Status
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="e-icon">📋</span>
                                <h3>Belum Ada Pengajuan</h3>
                                <p>Pengajuan adopsi dari user akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($adoptions->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">Halaman {{ $adoptions->currentPage() }} dari {{ $adoptions->lastPage() }}</div>
                <div class="pagination-links">
                    @if($adoptions->onFirstPage())
                        <span class="page-btn disabled">‹</span>
                    @else
                        <a href="{{ $adoptions->previousPageUrl() }}" class="page-btn">‹</a>
                    @endif
                    @for($i = 1; $i <= $adoptions->lastPage(); $i++)
                        @if($i == $adoptions->currentPage())
                            <span class="page-btn active">{{ $i }}</span>
                        @elseif(abs($i - $adoptions->currentPage()) <= 2)
                            <a href="{{ $adoptions->url($i) }}" class="page-btn">{{ $i }}</a>
                        @endif
                    @endfor
                    @if($adoptions->hasMorePages())
                        <a href="{{ $adoptions->nextPageUrl() }}" class="page-btn">›</a>
                    @else
                        <span class="page-btn disabled">›</span>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<!-- ═══ MODAL: DETAIL ═══ -->
<div class="modal-overlay" id="detailModal">
    <div class="modal-box">
        <div class="modal-title" id="dm_title">Detail Pengajuan</div>
        <div class="modal-sub" id="dm_sub"></div>

        <div class="modal-section">
            <div class="modal-section-title">Info Pemohon</div>
            <div id="dm_userinfo"></div>
        </div>

        <div class="modal-section">
            <div class="modal-section-title">Pesan / Alasan Adopsi</div>
            <div class="modal-text" id="dm_message" style="white-space:pre-line;"></div>
        </div>

        <div class="modal-section" id="dm_note_wrap" style="display:none">
            <div class="modal-section-title">Catatan Admin</div>
            <div class="modal-text" id="dm_note"></div>
        </div>

        <button class="btn-modal-close" onclick="closeModal('detailModal')">Tutup</button>
    </div>
</div>

<!-- ═══ MODAL: UPDATE STATUS ═══ -->
<div class="modal-overlay" id="statusModal">
    <div class="modal-box">
        <div class="modal-title" id="sm_title">Update Status</div>
        <div class="modal-sub" id="sm_sub"></div>

        <div class="modal-section">
            <div class="modal-section-title">Catatan untuk Pemohon (opsional)</div>
            <textarea class="admin-note-input" id="sm_note"
                placeholder="Tulis catatan untuk pemohon — alasan penolakan, jadwal survey, dll."></textarea>
        </div>

        <form id="approveForm" method="POST" style="margin-bottom:10px;">
            @csrf @method('PATCH')
            <input type="hidden" name="admin_note" id="approve_note">
            <button type="submit" class="btn-approve">✅ Setujui Pengajuan</button>
        </form>

        <form id="rejectForm" method="POST" style="margin-bottom:10px;">
            @csrf @method('PATCH')
            <input type="hidden" name="admin_note" id="reject_note">
            <button type="submit" class="btn-reject">🚫 Tolak Pengajuan</button>
        </form>

        <button class="btn-modal-close" onclick="closeModal('statusModal')">Batal</button>
    </div>
</div>

<script>
    // Filter by tab
    let activeStatus = 'all';
    let searchQuery = '';

    function filterStatus(status, btn) {
        activeStatus = status;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilter();
    }

    function filterTable() {
        searchQuery = document.getElementById('searchInput').value.toLowerCase();
        applyFilter();
    }

    function applyFilter() {
        const rows = document.querySelectorAll('#adoptionTable tr[data-status]');
        let visible = 0;
        rows.forEach(row => {
            const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
            const matchSearch = !searchQuery || row.dataset.name.includes(searchQuery) || row.dataset.email.includes(searchQuery);
            const show = matchStatus && matchSearch;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('tabCount').innerHTML = `Menampilkan <strong>${visible}</strong> pengajuan`;
    }

    // Detail modal
    function openDetail(id, userName, userEmail, animalName, animalBreed, date, status, message, adminNote) {
        document.getElementById('dm_title').textContent = `Detail Pengajuan #${id}`;
        document.getElementById('dm_sub').textContent = `${date} WIB`;

        const statusLabel = { pending: '⏳ Menunggu Review', approved: '✅ Disetujui', rejected: '🚫 Ditolak' }[status] || status;

        document.getElementById('dm_userinfo').innerHTML = `
            <div style="background:var(--cream);border-radius:10px;padding:12px 14px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:4px 0;border-bottom:1px solid var(--warm);">
                        <span style="color:var(--muted);font-weight:700;">Pemohon</span>
                        <span style="font-weight:800;">${userName}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:4px 0;border-bottom:1px solid var(--warm);">
                        <span style="color:var(--muted);font-weight:700;">Email</span>
                        <span style="font-weight:800;">${userEmail}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:4px 0;border-bottom:1px solid var(--warm);">
                        <span style="color:var(--muted);font-weight:700;">Hewan</span>
                        <span style="font-weight:800;">${animalName} (${animalBreed})</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:4px 0;">
                        <span style="color:var(--muted);font-weight:700;">Status</span>
                        <span style="font-weight:800;">${statusLabel}</span>
                    </div>
                </div>
            </div>`;

        document.getElementById('dm_message').textContent = message || 'Tidak ada pesan.';

        if (adminNote) {
            document.getElementById('dm_note_wrap').style.display = 'block';
            document.getElementById('dm_note').textContent = adminNote;
        } else {
            document.getElementById('dm_note_wrap').style.display = 'none';
        }

        document.getElementById('detailModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
<!-- Asumsi variabel looping lu namanya $adoption atau $item -->
<a href="{{ route('admin.adoptions.show', $adoption->id) }}" class="...">Lihat Detail</a>
    // Status modal
    function openStatus(id, userName, animalName) {
        document.getElementById('sm_title').textContent = `Update Status Pengajuan`;
        document.getElementById('sm_sub').textContent = `${userName} → ${animalName}`;

        document.getElementById('approveForm').action = `/admin/adoptions/${id}/approve`;
        document.getElementById('rejectForm').action  = `/admin/adoptions/${id}/reject`;

        // Sync note to hidden inputs on submit
        document.getElementById('approveForm').onsubmit = () => {
            document.getElementById('approve_note').value = document.getElementById('sm_note').value;
        };
        document.getElementById('rejectForm').onsubmit = () => {
            document.getElementById('reject_note').value = document.getElementById('sm_note').value;
        };

        document.getElementById('sm_note').value = '';
        document.getElementById('statusModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
        document.body.style.overflow = '';
    }

    // Close on backdrop click
    document.querySelectorAll('.modal-overlay').forEach(m => {
        m.addEventListener('click', e => { if (e.target === m) closeModal(m.id); });
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(m => closeModal(m.id));
        }
    });
</script>

</body>
</html>