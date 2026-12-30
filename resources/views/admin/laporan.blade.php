<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analitik — Furever Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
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
            --red:     #C62828; --red-bg:   #FFEBEE;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
            --blue:    #1565C0; --blue-bg:  #E3F2FD;
        }

        body { font-family: 'Nunito', sans-serif; background: #F8F9FA; color: var(--text); display: flex; min-height: 100vh; }

        /* ═══ SIDEBAR ═══ */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 24px 20px 20px; border-bottom: 2px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.7rem; color: var(--orange); text-decoration: none; display: flex; align-items: center; }
        .sb-logo a span { color: var(--brown); }
        .sb-logo-sub { font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }
        .sb-admin-badge { margin: 16px 20px; background: #FFF3E0; border: 1.5px solid var(--orange2); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .sb-admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1rem; color: white; font-weight: 800; flex-shrink: 0; }
        .sb-admin-name { font-size: 0.85rem; font-weight: 800; color: var(--brown); line-height: 1.2; }
        .sb-admin-role { font-size: 0.7rem; color: var(--orange); font-weight: 700; }
        .sb-nav { flex: 1; padding: 8px 0; }
        .sb-group-label { font-size: 0.62rem; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; color: var(--brown); padding: 18px 20px 6px; }
        .sb-link { display: flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 0.88rem; font-weight: 700; color: var(--muted); text-decoration: none; transition: all .18s; border-left: 3px solid transparent; }
        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: #FFF3E0; border-left-color: var(--orange); color: var(--orange); }
        .sb-badge { margin-left: auto; background: var(--warm); color: var(--muted); font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 50px; }
        .sb-bottom { padding: 16px 20px; border-top: 2px solid var(--warm); }
        .sb-bottom form button { display: flex; align-items: center; gap: 8px; font-family: 'Nunito', sans-serif; font-size: 0.85rem; font-weight: 700; color: var(--muted); background: none; border: none; cursor: pointer; padding: 8px 0; width: 100%; transition: color .18s; }
        .sb-bottom form button:hover { color: var(--orange); }

        /* ═══ MAIN ═══ */
        .main { margin-left: var(--sb-width); flex: 1; display: flex; flex-direction: column; }
        .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 68px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .topbar-left h1 { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .topbar-left p  { font-size: .78rem; font-weight: 600; color: var(--muted); margin-top: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .82rem; cursor: pointer; border: none; transition: all .18s; text-decoration: none; }
        .btn-orange { background: var(--orange); color: var(--white); }
        .btn-orange:hover { background: var(--brown); }
        .btn-outline { background: var(--white); color: var(--brown2); border: 1.5px solid var(--warm); }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }

        .content { padding: 28px 32px 60px; }

        /* ── STAT CARDS ── */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--white); border-radius: 16px; border: 1px solid var(--border); padding: 20px 22px; position: relative; overflow: hidden; }
        .stat-card::after { content: attr(data-icon); position: absolute; right: 14px; bottom: 8px; font-size: 3rem; opacity: .07; pointer-events: none; }
        .stat-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 10px; }
        .stat-icon { width: 40px; height: 40px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .stat-icon.orange { background: #FFF3E0; }
        .stat-icon.green  { background: var(--green-bg); }
        .stat-icon.blue   { background: var(--blue-bg); }
        .stat-icon.yellow { background: var(--yellow-bg); }
        .stat-delta { font-size: .72rem; font-weight: 800; padding: 3px 8px; border-radius: 50px; }
        .stat-delta.up   { background: var(--green-bg); color: var(--green); }
        .stat-delta.down { background: var(--red-bg);   color: var(--red); }
        .stat-delta.neutral { background: var(--yellow-bg); color: var(--yellow); }
        .stat-label { font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--muted); margin-bottom: 4px; }
        .stat-value { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--text); line-height: 1; }
        .stat-value small { font-family: 'Nunito', sans-serif; font-size: .9rem; font-weight: 700; color: var(--muted); margin-left: 2px; }
        .stat-sub { font-size: .72rem; font-weight: 700; color: var(--muted); margin-top: 5px; }

        /* ── CHARTS ROW ── */
        .charts-row { display: grid; grid-template-columns: 1fr 320px; gap: 20px; margin-bottom: 24px; }

        .panel { background: var(--white); border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }
        .panel-head { padding: 18px 22px 14px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .panel-title { font-family: 'Fredoka One', cursive; font-size: 1.05rem; color: var(--text); }
        .panel-body  { padding: 20px 22px; }

        /* Bar chart canvas */
        .chart-wrap { position: relative; height: 240px; }

        /* Distribusi hewan */
        .distrib-list { display: flex; flex-direction: column; gap: 16px; }
        .distrib-item {}
        .distrib-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .distrib-label { font-size: .85rem; font-weight: 800; color: var(--text); display: flex; align-items: center; gap: 7px; }
        .distrib-dot { width: 10px; height: 10px; border-radius: 50%; }
        .distrib-pct { font-size: .85rem; font-weight: 800; color: var(--muted); }
        .distrib-bar { height: 8px; border-radius: 50px; background: #F0F0F0; overflow: hidden; }
        .distrib-fill { height: 100%; border-radius: 50px; transition: width .6s ease; }

        .distrib-footer { margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .distrib-stat-label { font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--muted); margin-bottom: 3px; }
        .distrib-stat-val { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .distrib-stat-val.orange { color: var(--orange); }

        /* ── TABLE ── */
        .table-panel { margin-bottom: 24px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--muted); text-align: left; padding: 11px 18px; background: #FAFAFA; border-bottom: 1px solid var(--border); }
        .data-table td { padding: 14px 18px; font-size: .88rem; font-weight: 700; color: var(--text); border-bottom: 1px solid #F5F5F5; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #FAFAFA; }

        .rate-wrap { display: flex; align-items: center; gap: 8px; }
        .rate-bar  { flex: 1; height: 7px; border-radius: 50px; background: #F0F0F0; overflow: hidden; max-width: 80px; }
        .rate-fill { height: 100%; border-radius: 50px; background: var(--green); }
        .rate-fill.yellow { background: var(--yellow); }
        .rate-fill.red    { background: var(--red); }

        .td-green { color: var(--green); }
        .td-red   { color: var(--red); }

        @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2,1fr); } .charts-row { grid-template-columns: 1fr; } }
        @media (max-width: 700px)  { .content { padding: 16px; } }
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
    <a href="{{ route('admin.animals.index') }}" class="sb-link">Hewan</a>
    <a href="{{ route('admin.adoptions.index') }}" class="sb-link">Pengajuan Adopsi</a>
    <a href="{{ route('admin.users.index') }}" class="sb-link">Pengguna</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Keuangan</div>
    <a href="#" class="sb-link">Donasi Masuk <span class="sb-badge muted">Soon</span></a>
    <a href="{{ route('admin.laporan') }}" class="sb-link active">Laporan</a>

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

<!-- ═══ MAIN ═══ -->
<div class="main">

    <header class="topbar">
        <div class="topbar-left">
            <h1>Laporan & Analitik</h1>
            <p>Pantau performa adopsi dan statistik populasi hewan secara real-time.</p>
        </div>
        <div class="topbar-right">
            <span style="font-size:.78rem;font-weight:700;color:var(--muted);background:var(--warm);padding:8px 14px;border-radius:50px">
                {{ now()->startOfYear()->format('d M Y') }} – {{ now()->format('d M Y') }}
            </span>
        </div>
    </header>

    <div class="content">

        @php
            $totalAdopsi    = \App\Models\Adoption::count();
            $disetujui      = \App\Models\Adoption::where('status','approved')->count();
            $ditolak        = \App\Models\Adoption::where('status','rejected')->count();
            $pending        = \App\Models\Adoption::where('status','pending')->count();
            $successRate    = $totalAdopsi > 0 ? round($disetujui / $totalAdopsi * 100, 1) : 0;
            $totalHewan     = \App\Models\Animal::count();
            $hewanAvailable = \App\Models\Animal::where('status','available')->count();
            $totalUser      = \App\Models\User::where('is_admin',false)->count();
            $bulanIni       = \App\Models\Adoption::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
            $bulanLalu      = \App\Models\Adoption::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->count();
            $deltaAdopsi    = $bulanLalu > 0 ? round(($bulanIni - $bulanLalu) / $bulanLalu * 100) : 0;

            // Data per bulan (6 bulan terakhir)
            $months = collect(range(5,0))->map(function($i) {
                $d = now()->subMonths($i);
                return [
                    'label'    => $d->translatedFormat('M'),
                    'total'    => \App\Models\Adoption::whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count(),
                    'approved' => \App\Models\Adoption::where('status','approved')->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count(),
                ];
            });

            // Distribusi spesies
            $speciesCounts = \App\Models\Animal::selectRaw('species, count(*) as total')
                ->groupBy('species')->orderByDesc('total')->get();
            $totalSpecies = $speciesCounts->sum('total') ?: 1;

            // Rata-rata hari proses (approved — dari created ke updated)
            $avgDays = \App\Models\Adoption::where('status','approved')
                ->selectRaw('AVG(DATEDIFF(updated_at, created_at)) as avg_days')
                ->value('avg_days');
            $avgDays = round($avgDays ?? 0, 1);

            // Data tabel per bulan (6 bulan)
            $tableData = collect(range(5,0))->map(function($i) {
                $d = now()->subMonths($i);
                $tot  = \App\Models\Adoption::whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count();
                $appr = \App\Models\Adoption::where('status','approved')->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count();
                $rej  = \App\Models\Adoption::where('status','rejected')->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count();
                return [
                    'bulan'   => $d->translatedFormat('F Y'),
                    'total'   => $tot,
                    'approve' => $appr,
                    'tolak'   => $rej,
                    'rate'    => $tot > 0 ? round($appr/$tot*100,1) : 0,
                ];
            })->sortByDesc(fn($r) => $r['bulan'])->values();
        @endphp

        <!-- ── STAT CARDS ── -->
        <div class="stats-grid">
            <div class="stat-card" data-icon="🐾">
                <div class="stat-top">
                    <div class="stat-icon orange">🐾</div>
                    <span class="stat-delta {{ $deltaAdopsi >= 0 ? 'up' : 'down' }}">
                        {{ $deltaAdopsi >= 0 ? '' : '↓' }}{{ abs($deltaAdopsi) }}%
                    </span>
                </div>
                <div class="stat-label">Total Adopsi</div>
                <div class="stat-value">{{ number_format($totalAdopsi) }}</div>
                <div class="stat-sub">{{ $bulanIni }} pengajuan bulan ini</div>
            </div>

            <div class="stat-card" data-icon="✅">
                <div class="stat-top">
                    <div class="stat-icon green">✅</div>
                    <span class="stat-delta {{ $successRate >= 80 ? 'up' : 'neutral' }}">
                        {{ $successRate >= 80 ? '↑' : '~' }}
                    </span>
                </div>
                <div class="stat-label">Tingkat Keberhasilan</div>
                <div class="stat-value">{{ $successRate }}<small>%</small></div>
                <div class="stat-sub">{{ $disetujui }} disetujui dari {{ $totalAdopsi }}</div>
            </div>

            <div class="stat-card" data-icon="🐕">
                <div class="stat-top">
                    <div class="stat-icon blue">🐕</div>
                    <span class="stat-delta neutral">Bulan ini</span>
                </div>
                <div class="stat-label">Total Hewan</div>
                <div class="stat-value">{{ number_format($totalHewan) }}</div>
                <div class="stat-sub">{{ $hewanAvailable }} tersedia untuk adopsi</div>
            </div>

            <div class="stat-card" data-icon="⏱">
                <div class="stat-top">
                    <div class="stat-icon yellow">⏱</div>
                    <span class="stat-delta neutral">rata-rata</span>
                </div>
                <div class="stat-label">Rata-rata Proses</div>
                <div class="stat-value">{{ $avgDays > 0 ? $avgDays : '—' }}<small>{{ $avgDays > 0 ? ' hari' : '' }}</small></div>
                <div class="stat-sub">Dari pengajuan ke keputusan</div>
            </div>
        </div>

        <!-- ── CHARTS ROW ── -->
        <div class="charts-row">

            <!-- Bar chart -->
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Tren Adopsi Bulanan</div>
                    <span style="font-size:.75rem;font-weight:700;color:var(--muted)">6 bulan terakhir</span>
                </div>
                <div class="panel-body">
                    <div class="chart-wrap">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Distribusi spesies -->
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Distribusi Hewan</div>
                </div>
                <div class="panel-body">
                    @php
                        $colors = ['#E8742A','#7B3F1A','#2E7D32','#1565C0','#6A1B9A','#F57F17'];
                    @endphp
                    <div class="distrib-list">
                        @foreach($speciesCounts->take(5) as $i => $sp)
                        @php $pct = round($sp->total / $totalSpecies * 100); @endphp
                        <div class="distrib-item">
                            <div class="distrib-top">
                                <div class="distrib-label">
                                    <div class="distrib-dot" style="background:{{ $colors[$i % count($colors)] }}"></div>
                                    {{ ucfirst($sp->species) }}
                                </div>
                                <div class="distrib-pct">{{ $pct }}%</div>
                            </div>
                            <div class="distrib-bar">
                                <div class="distrib-fill" style="width:{{ $pct }}%;background:{{ $colors[$i % count($colors)] }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="distrib-footer">
                        <div>
                            <div class="distrib-stat-label">Total Populasi</div>
                            <div class="distrib-stat-val">{{ number_format($totalHewan) }}</div>
                        </div>
                        <div>
                            <div class="distrib-stat-label">Adoptable</div>
                            <div class="distrib-stat-val orange">{{ number_format($hewanAvailable) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TABLE ── -->
        <div class="panel table-panel">
            <div class="panel-head">
                <div class="panel-title">Detail Laporan Bulanan</div>
                <span style="font-size:.75rem;font-weight:700;color:var(--muted)">6 bulan terakhir</span>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Total Aplikasi</th>
                        <th>Disetujui</th>
                        <th>Ditolak</th>
                        <th>Pending</th>
                        <th>Success Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tableData as $row)
                    @php
                        $pending_row = $row['total'] - $row['approve'] - $row['tolak'];
                        $rateClass = $row['rate'] >= 80 ? '' : ($row['rate'] >= 60 ? 'yellow' : 'red');
                    @endphp
                    <tr>
                        <td style="font-weight:800">{{ $row['bulan'] }}</td>
                        <td>{{ $row['total'] }}</td>
                        <td class="td-green">{{ $row['approve'] }}</td>
                        <td class="td-red">{{ $row['tolak'] }}</td>
                        <td style="color:var(--yellow)">{{ max(0, $pending_row) }}</td>
                        <td>
                            <div class="rate-wrap">
                                {{ $row['rate'] }}%
                                <div class="rate-bar">
                                    <div class="rate-fill {{ $rateClass }}" style="width:{{ $row['rate'] }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>{{-- /content --}}
</div>{{-- /main --}}

<script>
    // Bar chart
    const labels  = @json($months->pluck('label'));
    const totals  = @json($months->pluck('total'));
    const approvd = @json($months->pluck('approved'));

    const ctx = document.getElementById('barChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Total Pengajuan',
                    data: totals,
                    backgroundColor: '#F5ECD7',
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Disetujui',
                    data: approvd,
                    backgroundColor: '#E8742A',
                    borderRadius: 8,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#7B3F1A',
                    titleFont: { family: 'Nunito', weight: '800' },
                    bodyFont:  { family: 'Nunito', weight: '600' },
                    cornerRadius: 10,
                    padding: 10,
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Nunito', weight: '700' }, color: '#9C7455' } },
                y: { grid: { color: '#F5ECD7' }, ticks: { font: { family: 'Nunito', weight: '700' }, color: '#9C7455' }, beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>