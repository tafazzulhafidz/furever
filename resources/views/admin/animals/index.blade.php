<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Hewan — Furever Admin</title>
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
            --sb-width: 256px;
            --border:  #EDEDED;
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
            --purple:  #6A1B9A; --purple-bg:#F3E5F5;
            --red:     #C62828; --red-bg:   #FFEBEE;
        }

        body { font-family: 'Nunito', sans-serif; background: #F8F9FA; color: var(--text); display: flex; min-height: 100vh; }

        /* ═══ SIDEBAR ═══ */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 24px 20px 20px; border-bottom: 2px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.7rem; color: var(--orange); text-decoration: none; display: flex; align-items: center; gap: 0; }
        .sb-logo a span { color: var(--brown); }
        .sb-logo-sub { font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }
        .sb-admin-badge { margin: 16px 20px; background: #FFF3E0; border: 1.5px solid var(--orange2); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .sb-admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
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

        /* ═══ MAIN ═══ */
        .main { margin-left: var(--sb-width); flex: 1; display: flex; flex-direction: column; }
        .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 72px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .topbar-title { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .topbar-title span { font-family: 'Nunito', sans-serif; font-size: 0.82rem; font-weight: 600; color: var(--muted); margin-left: 8px; }
        .btn-add { display: inline-flex; align-items: center; gap: 8px; background: var(--orange); color: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 9px 20px; border-radius: 50px; text-decoration: none; transition: background .2s; border: none; cursor: pointer; }
        .btn-add:hover { background: var(--brown); }
        .content { padding: 28px 32px; flex: 1; }

        /* ═══ FILTER BAR ═══ */
        .filter-bar { background: var(--white); border-radius: 16px; border: 1px solid var(--border); padding: 16px 20px; display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .search-wrap { position: relative; flex: 1; min-width: 200px; }
        .search-wrap .s-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.9rem; color: var(--muted); pointer-events: none; }
        .search-input { width: 100%; padding: 9px 12px 9px 36px; border: 1.5px solid var(--warm); border-radius: 10px; font-family: 'Nunito', sans-serif; font-size: 0.88rem; font-weight: 600; color: var(--text); outline: none; transition: border-color .2s; background: #FAFAFA; }
        .search-input:focus { border-color: var(--orange); background: var(--white); }
        .search-input::placeholder { color: var(--muted); }
        .filter-select { padding: 9px 32px 9px 12px; border: 1.5px solid var(--warm); border-radius: 10px; font-family: 'Nunito', sans-serif; font-size: 0.85rem; font-weight: 700; color: var(--brown2); background: #FAFAFA; outline: none; cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%239C7455' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; transition: border-color .2s; }
        .filter-select:focus { border-color: var(--orange); }
        .result-info { font-size: 0.82rem; font-weight: 700; color: var(--muted); white-space: nowrap; }
        .result-info strong { color: var(--orange); }

        /* ═══ TABLE ═══ */
        .panel { background: var(--white); border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { text-align: left; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); padding: 13px 20px; background: #FAFAFA; border-bottom: 1px solid var(--border); white-space: nowrap; }
        .data-table td { padding: 14px 20px; font-size: 0.88rem; font-weight: 600; color: var(--text); border-bottom: 1px solid #F5F5F5; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #FEFAF6; }
        .animal-info { display: flex; align-items: center; gap: 12px; }
        .animal-thumb { width: 44px; height: 44px; border-radius: 10px; background: var(--warm); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; overflow: hidden; flex-shrink: 0; }
        .animal-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .animal-name { font-weight: 800; font-size: 0.92rem; color: var(--brown); }
        .animal-sub { font-size: 0.75rem; color: var(--muted); font-weight: 600; margin-top: 1px; }
        .pill { display: inline-flex; align-items: center; gap: 4px; font-size: 0.72rem; font-weight: 800; padding: 3px 10px; border-radius: 50px; }
        .pill.available { background: var(--green-bg); color: var(--green); }
        .pill.pending   { background: var(--yellow-bg); color: var(--yellow); }
        .pill.adopted   { background: var(--purple-bg); color: var(--purple); }
        .action-group { display: flex; gap: 6px; align-items: center; }
        .btn-xs { display: inline-flex; align-items: center; gap: 4px; font-family: 'Nunito', sans-serif; font-size: 0.75rem; font-weight: 800; padding: 6px 12px; border-radius: 8px; border: none; cursor: pointer; text-decoration: none; transition: all .15s; }
        .btn-xs.outline { background: transparent; color: var(--brown2); border: 1.5px solid var(--border); }
        .btn-xs.outline:hover { border-color: var(--orange); color: var(--orange); background: #FFF3E0; }
        .btn-xs.danger { background: var(--red-bg); color: var(--red); }
        .btn-xs.danger:hover { background: var(--red); color: white; }
        .trait-tags { display: flex; gap: 4px; flex-wrap: wrap; }
        .trait-tag { font-size: 0.68rem; font-weight: 800; padding: 2px 8px; border-radius: 50px; background: var(--warm); color: var(--brown2); }
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state .empty-icon { font-size: 4rem; margin-bottom: 12px; }
        .empty-state h3 { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--brown); margin-bottom: 8px; }
        .empty-state p { color: var(--muted); font-size: 0.9rem; font-weight: 600; margin-bottom: 20px; }
        .alert { padding: 12px 18px; border-radius: 12px; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .alert.error   { background: var(--red-bg);   color: var(--red);   border: 1px solid #FFCDD2; }
        .pagination-wrap { padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .pagination-info { font-size: 0.8rem; font-weight: 700; color: var(--muted); }
        .pagination-links { display: flex; gap: 4px; }
        .page-btn { width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid var(--border); background: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.82rem; color: var(--brown2); cursor: pointer; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all .15s; }
        .page-btn:hover { border-color: var(--orange); color: var(--orange); }
        .page-btn.active { background: var(--orange); border-color: var(--orange); color: var(--white); }
        .page-btn.disabled { opacity: .4; pointer-events: none; }
        .stats-strip { display: flex; gap: 12px; margin-bottom: 20px; }
        .stat-chip { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 12px 18px; display: flex; align-items: center; gap: 10px; flex: 1; }
        .stat-chip-icon { font-size: 1.4rem; }
        .stat-chip-val { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); line-height: 1; }
        .stat-chip-label { font-size: 0.72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
    </style>
</head>
<body>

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
        <a href="{{ route('admin.animals.index') }}" class="sb-link active">
            Hewan
        </a>
        <a href="{{ route('admin.adoptions.index') }}" class="sb-link">Pengajuan Adopsi</a>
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

<div class="main">
    <header class="topbar">
        <div class="topbar-title">
            Kelola Hewan
            
        </div>
        <a href="{{ route('admin.animals.create') }}" class="btn-add">+ Tambah Hewan</a>
    </header>

    <div class="content">
        @if(session('success'))
            <div class="alert success"> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="stats-strip">
            <div class="stat-chip">
                <span class="stat-chip-icon"></span>
                <div>
                    <div class="stat-chip-val">{{ \App\Models\Animal::count() }}</div>
                    <div class="stat-chip-label">Total Hewan</div>
                </div>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-icon">🟢</span>
                <div>
                    <div class="stat-chip-val" style="color:var(--green)">{{ \App\Models\Animal::where('status','available')->count() }}</div>
                    <div class="stat-chip-label">Tersedia</div>
                </div>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-icon">🟡</span>
                <div>
                    <div class="stat-chip-val" style="color:var(--yellow)">{{ \App\Models\Animal::where('status','pending')->count() }}</div>
                    <div class="stat-chip-label">Diproses</div>
                </div>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-icon">🟣</span>
                <div>
                    <div class="stat-chip-val" style="color:var(--purple)">{{ \App\Models\Animal::where('status','adopted')->count() }}</div>
                    <div class="stat-chip-label">Diadopsi</div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="search-wrap">
                <input type="text" class="search-input" id="searchInput"
                    placeholder="Cari nama, ras, atau jenis..."
                    oninput="filterTable()"
                    value="{{ request('search') }}">
            </div>
            <select class="filter-select" id="speciesFilter" onchange="filterTable()">
                <option value="">Semua Jenis</option>
                <option value="kucing">Kucing</option>
                <option value="anjing">Anjing</option>
                <option value="kelinci">Kelinci</option>
                <option value="burung">Burung</option>
            </select>
            <select class="filter-select" id="statusFilter" onchange="filterTable()">
                <option value="">Semua Status</option>
                <option value="available">🟢 Tersedia</option>
                <option value="pending">🟡 Diproses</option>
                <option value="adopted">🟣 Diadopsi</option>
            </select>
            <span class="result-info">
                Menampilkan <strong id="result-count">{{ $animals->count() }}</strong> dari {{ $animals->total() }}
            </span>
        </div>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Hewan</th>
                        <th>Jenis</th>
                        <th>Kelamin</th>
                        <th>Usia</th>
                        <th>Sifat</th>
                        <th>Status</th>
                        <th>Ditambahkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    @forelse($animals as $animal)
                    <tr data-species="{{ strtolower($animal->species) }}"
                        data-status="{{ $animal->status }}"
                        data-name="{{ strtolower($animal->name) }}"
                        data-breed="{{ strtolower($animal->breed ?? '') }}">
                        <td>
                            <div class="animal-info">
                                <div class="animal-thumb">
                                    @if($animal->photo)
                                        <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                                    @else
                                        {{ match(strtolower($animal->species)) { 'kucing'=>'🐱','anjing'=>'🐕','kelinci'=>'🐰','burung'=>'🦜',default=>'🐾' } }}
                                    @endif
                                </div>
                                <div>
                                    <div class="animal-name">{{ $animal->name }}</div>
                                    <div class="animal-sub">{{ $animal->breed ?? $animal->species }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ ucfirst($animal->species) }}</td>
                        <td>{{ ucfirst($animal->gender) }}</td>
                        <td>{{ $animal->age }} {{ $animal->age_unit ?? 'thn' }}</td>
                        <td>
                            <div class="trait-tags">
                                @foreach(array_slice((array)($animal->traits ?? []), 0, 2) as $trait)
                                    <span class="trait-tag">{{ $trait }}</span>
                                @endforeach
                                @if(count((array)($animal->traits ?? [])) > 2)
                                    <span class="trait-tag">+{{ count((array)$animal->traits) - 2 }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="pill {{ $animal->status }}">
                                {{ match($animal->status) { 'available'=>'🟢 Tersedia','pending'=>'🟡 Diproses','adopted'=>'🟣 Diadopsi',default=>$animal->status } }}
                            </span>
                        </td>
                        <td style="color:var(--muted); font-size:.8rem">{{ $animal->created_at->format('d M Y') }}</td>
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
                    <tr><td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">🐾</div>
                            <h3>Belum Ada Hewan</h3>
                            <p>Mulai tambahkan hewan pertama ke platform Furever!</p>
                            <a href="{{ route('admin.animals.create') }}" class="btn-add">+ Tambah Hewan Pertama</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>

            @if($animals->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">Halaman {{ $animals->currentPage() }} dari {{ $animals->lastPage() }}</div>
                <div class="pagination-links">
                    @if($animals->onFirstPage())
                        <span class="page-btn disabled">‹</span>
                    @else
                        <a href="{{ $animals->previousPageUrl() }}" class="page-btn">‹</a>
                    @endif
                    @for($i = 1; $i <= $animals->lastPage(); $i++)
                        @if($i == $animals->currentPage())
                            <span class="page-btn active">{{ $i }}</span>
                        @elseif(abs($i - $animals->currentPage()) <= 2)
                            <a href="{{ $animals->url($i) }}" class="page-btn">{{ $i }}</a>
                        @endif
                    @endfor
                    @if($animals->hasMorePages())
                        <a href="{{ $animals->nextPageUrl() }}" class="page-btn">›</a>
                    @else
                        <span class="page-btn disabled">›</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function filterTable() {
    const search  = document.getElementById('searchInput').value.toLowerCase();
    const species = document.getElementById('speciesFilter').value.toLowerCase();
    const status  = document.getElementById('statusFilter').value.toLowerCase();
    const rows    = document.querySelectorAll('#table-body tr[data-species]');
    let visible = 0;
    rows.forEach(row => {
        const matchSearch  = !search  || row.dataset.name.includes(search) || row.dataset.breed.includes(search) || row.dataset.species.includes(search);
        const matchSpecies = !species || row.dataset.species === species;
        const matchStatus  = !status  || row.dataset.status === status;
        const show = matchSearch && matchSpecies && matchStatus;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('result-count').textContent = visible;
}
</script>
</body>
</html>