<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan — Furever Admin</title>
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
            --red:     #C62828; --red-bg:   #FFEBEE;
            --blue:    #1565C0; --blue-bg:  #E3F2FD;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
        }

        body { font-family: 'Nunito', sans-serif; background: #F8F9FA; color: var(--text); display: flex; min-height: 100vh; }

        /* ═══ SIDEBAR ═══ */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 24px 20px 20px; border-bottom: 2px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.7rem; color: var(--orange); text-decoration: none; display: flex; align-items: center; }
        .sb-logo a span { color: var(--brown); }
        .sb-logo-sub { font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }
        .sb-admin-badge { margin: 16px 20px; background: #FFF3E0; border: 1.5px solid var(--orange2); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .sb-admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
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
        .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 72px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .topbar-title { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .topbar-title span { font-family: 'Nunito', sans-serif; font-size: 0.82rem; font-weight: 600; color: var(--muted); margin-left: 8px; }
        .content { padding: 28px 32px; flex: 1; }

        /* ═══ ALERT ═══ */
        .alert { padding: 12px 18px; border-radius: 12px; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .alert.danger  { background: var(--red-bg);   color: var(--red);   border: 1px solid #EF9A9A; }

        /* ═══ LAYOUT GRID ═══ */
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .settings-grid.full { grid-template-columns: 1fr; }

        /* ═══ CARD ═══ */
        .card { background: var(--white); border-radius: 18px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 20px; }
        .card-header { padding: 20px 24px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px; }
        .card-header h2 { font-family: 'Fredoka One', cursive; font-size: 1.1rem; color: var(--text); }
        .card-header p  { font-size: 0.8rem; color: var(--muted); font-weight: 600; margin-top: 2px; }
        .card-body { padding: 24px; }

        /* ═══ PROFILE HERO ═══ */
        .profile-hero { display: flex; align-items: center; gap: 20px; padding: 24px; border-bottom: 1px solid var(--border); }
        .profile-avatar-wrap { position: relative; flex-shrink: 0; }
        .profile-avatar {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, var(--orange2), var(--brown));
            display: flex; align-items: center; justify-content: center;
            font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--white);
            border: 3px solid var(--warm);
        }
        .profile-info h3 { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .profile-info .email { font-size: 0.85rem; color: var(--muted); font-weight: 600; margin-top: 3px; }
        .profile-meta { display: flex; gap: 20px; margin-top: 10px; flex-wrap: wrap; }
        .meta-item { font-size: 0.78rem; font-weight: 700; color: var(--muted); display: flex; align-items: center; gap: 5px; }
        .meta-item strong { color: var(--text); }
        .badge-role { display: inline-flex; align-items: center; gap: 4px; background: #FFF3E0; border: 1px solid var(--orange2); color: var(--orange); font-size: 0.72rem; font-weight: 800; padding: 3px 10px; border-radius: 50px; margin-left: 8px; vertical-align: middle; }

        /* ═══ FORM ═══ */
        .form-group { margin-bottom: 18px; }
        .form-group:last-child { margin-bottom: 0; }
        .form-group label { display: block; font-size: 0.78rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 7px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid var(--warm); border-radius: 10px; font-family: 'Nunito', sans-serif; font-size: 0.9rem; font-weight: 600; color: var(--text); outline: none; transition: border-color .2s; background: #FAFAFA; }
        .form-control:focus { border-color: var(--orange2); background: var(--white); }
        .form-control:disabled { opacity: .5; cursor: not-allowed; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-hint { font-size: 0.75rem; color: var(--muted); font-weight: 600; margin-top: 5px; }

        .input-group { position: relative; }
        .input-group .form-control { padding-right: 42px; }
        .input-group .toggle-pw { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1rem; color: var(--muted); }

        /* ═══ BUTTONS ═══ */
        .btn-save { display: inline-flex; align-items: center; gap: 8px; background: var(--orange); color: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: none; cursor: pointer; transition: background .2s; }
        .btn-save:hover { background: var(--brown); }
        .btn-outline { display: inline-flex; align-items: center; gap: 8px; background: transparent; color: var(--brown2); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: 2px solid var(--warm); cursor: pointer; transition: all .2s; text-decoration: none; }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }
        .btn-danger { display: inline-flex; align-items: center; gap: 8px; background: var(--red-bg); color: var(--red); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: none; cursor: pointer; transition: all .2s; }
        .btn-danger:hover { background: var(--red); color: var(--white); }
        .card-footer { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }

        /* ═══ TOGGLE SWITCH ═══ */
        .toggle-row { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #F5F5F5; }
        .toggle-row:last-child { border-bottom: none; }
        .toggle-info h4 { font-size: 0.88rem; font-weight: 800; color: var(--text); }
        .toggle-info p  { font-size: 0.78rem; color: var(--muted); font-weight: 600; margin-top: 2px; }
        .switch { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; inset: 0; background: var(--warm); border-radius: 50px; cursor: pointer; transition: .3s; }
        .slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: var(--white); border-radius: 50%; transition: .3s; }
        .switch input:checked + .slider { background: var(--orange); }
        .switch input:checked + .slider::before { transform: translateX(20px); }

        /* ═══ DANGER ZONE ═══ */
        .danger-zone { border: 1.5px solid #FFCDD2; border-radius: 18px; overflow: hidden; margin-bottom: 20px; }
        .danger-zone .card-header { background: var(--red-bg); border-bottom-color: #FFCDD2; }
        .danger-zone .card-header h2 { color: var(--red); }
        .danger-item { display: flex; align-items: center; justify-content: space-between; padding: 18px 24px; border-bottom: 1px solid #FFCDD2; gap: 16px; flex-wrap: wrap; }
        .danger-item:last-child { border-bottom: none; }
        .danger-item h4 { font-size: 0.88rem; font-weight: 800; color: var(--text); }
        .danger-item p  { font-size: 0.78rem; color: var(--muted); font-weight: 600; margin-top: 2px; }

        /* ═══ STAT MINI ═══ */
        .stat-mini-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat-mini { background: var(--white); border-radius: 14px; border: 1px solid var(--border); padding: 16px; text-align: center; }
        .stat-mini .val { font-family: 'Fredoka One', cursive; font-size: 1.8rem; color: var(--orange); line-height: 1; }
        .stat-mini .lbl { font-size: 0.72rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-top: 4px; }

        /* ═══ SECTION TABS ═══ */
        .tabs { display: flex; gap: 4px; background: var(--warm); border-radius: 12px; padding: 4px; margin-bottom: 24px; }
        .tab-btn { flex: 1; padding: 9px 16px; border-radius: 9px; border: none; background: transparent; font-family: 'Nunito', sans-serif; font-size: 0.85rem; font-weight: 800; color: var(--muted); cursor: pointer; transition: all .2s; }
        .tab-btn.active { background: var(--white); color: var(--orange); box-shadow: 0 2px 8px var(--shadow); }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        @media (max-width: 960px) { .settings-grid { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; } .stat-mini-grid { grid-template-columns: 1fr 1fr; } }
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
    <a href="{{ route('admin.users.index') }}" class="sb-link">Pengguna</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Keuangan</div>
    <a href="#" class="sb-link">Donasi Masuk <span class="sb-badge muted">Soon</span></a>
    <a href="{{ route('admin.laporan') }}" class="sb-link">Laporan</a>

    <div class="sb-group-label" style="color: var(--brown); font-weight: 900; font-size: 0.7rem;">Sistem</div>
    <a href="{{ route('profile.edit') }}" class="sb-link active">Pengaturan</a>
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
        <div class="topbar-title">
            Pengaturan
            <span>Kelola profil dan keamanan akun</span>
        </div>
    </header>

    <div class="content">

        @if(session('status') === 'profile-updated')
            <div class="alert success">✓ Profil berhasil diperbarui.</div>
        @endif
        @if(session('status') === 'password-updated')
            <div class="alert success">✓ Password berhasil diubah.</div>
        @endif
        @if(session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>
        @endif

        <!-- Profile Hero -->
        <div class="card" style="margin-bottom:20px">
            <div class="profile-hero">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
                <div class="profile-info">
                    <h3>
                        {{ auth()->user()->name }}
                        <span class="badge-role">⚡ Super Admin</span>
                    </h3>
                    <div class="email">{{ auth()->user()->email }}</div>
                    <div class="profile-meta">
                        <div class="meta-item">Bergabung: <strong>{{ auth()->user()->created_at->format('d M Y') }}</strong></div>
                        <div class="meta-item">Email: <strong>{{ auth()->user()->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('profil', this)">Profil</button>
            <button class="tab-btn" onclick="switchTab('password', this)">Password</button>
            <button class="tab-btn" onclick="switchTab('notifikasi', this)">Notifikasi</button>
            <button class="tab-btn" onclick="switchTab('bahaya', this)">Zona Bahaya</button>
        </div>

        <!-- ── TAB: PROFIL ── -->
        <div class="tab-panel active" id="tab-profil">
            <div class="settings-grid">
                <div>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2>Informasi Profil</h2>
                                <p>Perbarui nama dan alamat email akun Anda</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf @method('PATCH')
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', auth()->user()->name) }}" required />
                                    @error('name')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Alamat Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', auth()->user()->email) }}" required />
                                    @error('email')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                                    @if(auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                                        <p class="form-hint" style="color:var(--red)">⚠ Email belum terverifikasi.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <span class="form-hint">Perubahan akan langsung tersimpan</span>
                                <button type="submit" class="btn-save">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div>
                    <!-- Info akun -->
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2>Info Akun</h2>
                                <p>Ringkasan aktivitas akun Anda</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="stat-mini-grid">
                                <div class="stat-mini">
                                    <div class="val">{{ \App\Models\User::count() }}</div>
                                    <div class="lbl">Total User</div>
                                </div>
                                <div class="stat-mini">
                                    <div class="val">{{ \App\Models\User::where('is_admin', true)->count() }}</div>
                                    <div class="lbl">Admin</div>
                                </div>
                                <div class="stat-mini">
                                    <div class="val">{{ \App\Models\User::whereMonth('created_at', now()->month)->count() }}</div>
                                    <div class="lbl">Baru Bulan Ini</div>
                                </div>
                            </div>
                            <div class="toggle-row" style="padding-top:0">
                                <div class="toggle-info">
                                    <h4>Status Akun</h4>
                                    <p>Akun Anda saat ini aktif</p>
                                </div>
                                <span style="font-size:.82rem;font-weight:800;color:var(--green);background:var(--green-bg);padding:4px 12px;border-radius:50px">Aktif</span>
                            </div>
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <h4>Verifikasi Email</h4>
                                    <p>{{ auth()->user()->email }}</p>
                                </div>
                                @if(auth()->user()->email_verified_at)
                                    <span style="font-size:.82rem;font-weight:800;color:var(--blue);background:var(--blue-bg);padding:4px 12px;border-radius:50px">Terverifikasi</span>
                                @else
                                    <span style="font-size:.82rem;font-weight:800;color:var(--red);background:var(--red-bg);padding:4px 12px;border-radius:50px">Belum</span>
                                @endif
                            </div>
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <h4>Bergabung Sejak</h4>
                                    <p>{{ auth()->user()->created_at->format('d F Y') }}</p>
                                </div>
                                <span style="font-size:.82rem;font-weight:700;color:var(--muted)">
                                    {{ auth()->user()->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB: PASSWORD ── -->
        <div class="tab-panel" id="tab-password">
            <div class="settings-grid">
                <div>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2>Ubah Password</h2>
                                <p>Gunakan password yang kuat dan unik</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf @method('PUT')
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Password Saat Ini</label>
                                    <div class="input-group">
                                        <input type="password" id="cur_pw" name="current_password" class="form-control" placeholder="••••••••" autocomplete="current-password" />
                                        <button type="button" class="toggle-pw" onclick="togglePw('cur_pw', this)">👁</button>
                                    </div>
                                    @error('current_password', 'updatePassword')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" id="new_pw" name="password" class="form-control" placeholder="Min. 8 karakter" autocomplete="new-password" />
                                        <button type="button" class="toggle-pw" onclick="togglePw('new_pw', this)">👁</button>
                                    </div>
                                    @error('password', 'updatePassword')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Konfirmasi Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" id="conf_pw" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" />
                                        <button type="button" class="toggle-pw" onclick="togglePw('conf_pw', this)">👁</button>
                                    </div>
                                </div>
                                <div class="form-hint" style="background:var(--yellow-bg);border:1px solid #FFE082;border-radius:8px;padding:10px 14px;color:var(--yellow)">
                                    ⚠ Setelah mengubah password, Anda akan diminta login ulang di semua perangkat.
                                </div>
                            </div>
                            <div class="card-footer">
                                <span></span>
                                <button type="submit" class="btn-save">Simpan Password</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div>
                    <div class="card">
                        <div class="card-header">
                            <div><h2>Tips Keamanan</h2><p>Saran untuk menjaga akun Anda tetap aman</p></div>
                        </div>
                        <div class="card-body">
                            @foreach([
                                ['','Gunakan minimal 8 karakter'],
                                ['','Kombinasikan huruf besar, kecil, angka & simbol'],
                                ['','Jangan gunakan password yang sama di platform lain'],
                                ['','Ganti password secara berkala (tiap 3-6 bulan'],
                                ['','Jangan bagikan password kepada siapapun'],
                            ] as [$icon, $tip])
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <h4>{{ $icon }} {{ $tip }}</h4>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB: NOTIFIKASI ── -->
        <div class="tab-panel" id="tab-notifikasi">
            <div class="settings-grid">
                <div class="card">
                    <div class="card-header">
                        <div><h2>Preferensi Notifikasi</h2><p>Atur notifikasi yang ingin Anda terima</p></div>
                    </div>
                    <div class="card-body">
                        @foreach([
                            ['Pengajuan Adopsi Baru', 'Notifikasi saat ada pengajuan adopsi masuk', true],
                            ['Adopsi Disetujui', 'Notifikasi saat admin menyetujui adopsi', true],
                            ['Pengguna Baru', 'Notifikasi saat ada user baru mendaftar', false],
                            ['Laporan Mingguan', 'Ringkasan aktivitas platform setiap Senin', false],
                            ['Donasi Masuk', 'Notifikasi saat ada donasi baru diterima', true],
                        ] as [$title, $desc, $checked])
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <h4>{{ $title }}</h4>
                                <p>{{ $desc }}</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" {{ $checked ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <span class="form-hint">Pengaturan notifikasi (coming soon)</span>
                        <button class="btn-save" disabled style="opacity:.5;cursor:not-allowed">Simpan</button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div><h2>Notifikasi Email</h2><p>Pilih email yang ingin dikirim ke {{ auth()->user()->email }}</p></div>
                    </div>
                    <div class="card-body">
                        @foreach([
                            ['Ringkasan Harian', 'Laporan aktivitas harian platform', false],
                            ['Alert Keamanan', 'Pemberitahuan login dari perangkat baru', true],
                            ['Newsletter Admin', 'Update fitur dan pengumuman platform', false],
                        ] as [$title, $desc, $checked])
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <h4>{{ $title }}</h4>
                                <p>{{ $desc }}</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" {{ $checked ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB: ZONA BAHAYA ── -->
        <div class="tab-panel" id="tab-bahaya">
            <div class="danger-zone">
                <div class="card-header">
                    <div><h2>Zona Bahaya</h2><p>Tindakan di bawah ini bersifat permanen dan tidak bisa dibatalkan</p></div>
                </div>
                <div class="danger-item">
                    <div>
                        <h4>Hapus Akun</h4>
                        <p>Setelah dihapus, semua data akun Anda akan dihapus secara permanen. Pastikan Anda sudah mengunduh data yang diperlukan.</p>
                    </div>
                    <button class="btn-danger" onclick="document.getElementById('modal-hapus').classList.add('open')">🗑 Hapus Akun</button>
                </div>
            </div>
        </div>

    </div>{{-- /content --}}
</div>{{-- /main --}}

<!-- ═══ MODAL HAPUS AKUN ═══ -->
<div class="modal-overlay" id="modal-hapus" style="display:none;position:fixed;inset:0;background:rgba(61,31,10,.5);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(2px)">
    <div style="background:var(--white);border-radius:20px;padding:32px;width:420px;max-width:95vw;box-shadow:0 24px 60px rgba(0,0,0,.18)">
        <h2 style="font-family:'Fredoka One',cursive;font-size:1.3rem;color:var(--red);margin-bottom:8px">⚠ Hapus Akun</h2>
        <p style="font-size:.88rem;color:var(--muted);font-weight:600;margin-bottom:20px;line-height:1.6">Tindakan ini tidak bisa dibatalkan. Semua data akan dihapus permanen. Masukkan password untuk konfirmasi.</p>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf @method('DELETE')
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required />
                @error('password', 'userDeletion')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px">
                <button type="button" class="btn-outline" onclick="document.getElementById('modal-hapus').classList.remove('open')">Batal</button>
                <button type="submit" class="btn-danger">🗑 Ya, Hapus Akun</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(name, btn) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + name).classList.add('active');
        btn.classList.add('active');
    }

    function togglePw(id, btn) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
        btn.textContent = input.type === 'password' ? '👁' : '';
    }

    // Auto open tab jika ada error password
    @if($errors->hasBag('updatePassword'))
        switchTab('password', document.querySelectorAll('.tab-btn')[1]);
    @endif
    @if($errors->hasBag('userDeletion'))
        document.getElementById('modal-hapus').style.display = 'flex';
    @endif
</script>

</body>
</html>