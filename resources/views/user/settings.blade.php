<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user_dashboard.css') }}">
    <style>
        /* ── PAGE-SPECIFIC STYLES ── */
        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-family: 'Fredoka One', cursive; font-size: 1.8rem; color: var(--brown); line-height: 1.2; margin-bottom: 4px; }
        .page-header p  { font-size: 0.92rem; font-weight: 600; color: var(--muted); }

        /* Profile hero */
        .profile-hero {
            background: var(--white);
            border-radius: 20px;
            border: 1.5px solid var(--warm);
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }
        .hero-avatar {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, var(--orange2), var(--brown));
            display: flex; align-items: center; justify-content: center;
            font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--white);
            border: 3px solid var(--warm); flex-shrink: 0; overflow: hidden;
        }
        .hero-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .hero-info h2 { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--brown); }
        .hero-info .email { font-size: 0.85rem; color: var(--muted); font-weight: 600; margin-top: 3px; }
        .hero-meta { display: flex; gap: 16px; margin-top: 10px; flex-wrap: wrap; }
        .hero-meta-item { font-size: 0.78rem; font-weight: 700; color: var(--muted); }
        .hero-meta-item strong { color: var(--brown2); }

        /* Completion ring mini */
        .hero-completion {
            margin-left: auto; flex-shrink: 0;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
        }
        .ring-mini { position: relative; width: 70px; height: 70px; }
        .ring-mini svg { transform: rotate(-90deg); }
        .ring-mini .ring-text { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .ring-mini .ring-pct { font-family: 'Fredoka One', cursive; font-size: 1rem; color: var(--brown); line-height: 1; }
        .ring-mini .ring-sub { font-size: 0.58rem; font-weight: 700; color: var(--muted); }
        .hero-completion span { font-size: 0.72rem; font-weight: 800; color: var(--muted); }

        /* Tabs */
        .tabs { display: flex; gap: 4px; background: var(--warm); border-radius: 14px; padding: 4px; margin-bottom: 22px; }
        .tab-btn { flex: 1; padding: 9px 12px; border-radius: 11px; border: none; background: transparent; font-family: 'Nunito', sans-serif; font-size: 0.82rem; font-weight: 800; color: var(--muted); cursor: pointer; transition: all .2s; }
        .tab-btn.active { background: var(--white); color: var(--orange); box-shadow: 0 2px 8px rgba(123,63,26,.12); }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Grid */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .one-col  { display: grid; grid-template-columns: 1fr; gap: 18px; }

        /* Card */
        .card { background: var(--white); border-radius: 18px; border: 1.5px solid var(--warm); overflow: hidden; margin-bottom: 18px; }
        .card:last-child { margin-bottom: 0; }
        .card-head { padding: 18px 22px 14px; border-bottom: 1.5px solid var(--warm); }
        .card-head h3 { font-family: 'Fredoka One', cursive; font-size: 1rem; color: var(--brown); }
        .card-head p  { font-size: 0.78rem; font-weight: 600; color: var(--muted); margin-top: 2px; }
        .card-body { padding: 22px; }
        .card-foot { padding: 14px 22px; border-top: 1.5px solid var(--warm); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-group:last-child { margin-bottom: 0; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid var(--warm); border-radius: 10px; font-family: 'Nunito', sans-serif; font-size: 0.9rem; font-weight: 600; color: var(--text); outline: none; transition: border-color .2s; background: #FAFAFA; }
        .form-control:focus { border-color: var(--orange2); background: var(--white); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-hint { font-size: 0.75rem; color: var(--muted); font-weight: 600; margin-top: 5px; }
        .form-hint.error { color: var(--red); }

        .input-group { position: relative; }
        .input-group .form-control { padding-right: 44px; }
        .input-group .eye-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1rem; color: var(--muted); }

        /* Buttons */
        .btn-save { display: inline-flex; align-items: center; gap: 7px; background: var(--orange); color: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: none; cursor: pointer; transition: background .2s; }
        .btn-save:hover { background: var(--brown); }
        .btn-save:disabled { opacity: .5; cursor: not-allowed; }
        .btn-outline { display: inline-flex; align-items: center; gap: 7px; background: transparent; color: var(--brown2); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: 2px solid var(--warm); cursor: pointer; transition: all .2s; text-decoration: none; }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }
        .btn-danger { display: inline-flex; align-items: center; gap: 7px; background: var(--red-bg); color: var(--red); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; padding: 10px 22px; border-radius: 50px; border: none; cursor: pointer; transition: all .2s; }
        .btn-danger:hover { background: var(--red); color: var(--white); }

        /* Toggle switch */
        .toggle-row { display: flex; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1px solid #FAF3E8; }
        .toggle-row:last-child { border-bottom: none; }
        .toggle-info h4 { font-size: 0.88rem; font-weight: 800; color: var(--text); }
        .toggle-info p  { font-size: 0.78rem; color: var(--muted); font-weight: 600; margin-top: 2px; }
        .switch { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; inset: 0; background: var(--warm); border-radius: 50px; cursor: pointer; transition: .3s; }
        .slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: var(--white); border-radius: 50%; transition: .3s; }
        .switch input:checked + .slider { background: var(--orange); }
        .switch input:checked + .slider::before { transform: translateX(20px); }

        /* Alert */
        .alert { padding: 12px 16px; border-radius: 12px; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 8px; margin-bottom: 18px; }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .alert.danger  { background: var(--red-bg);   color: var(--red);   border: 1px solid #EF9A9A; }
        .alert.warn    { background: var(--yellow-bg); color: var(--yellow); border: 1px solid #FFE082; }

        /* Checklist kelengkapan */
        .check-list { display: flex; flex-direction: column; gap: 10px; }
        .check-item { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 700; color: var(--brown2); }
        .check-item.done { color: var(--muted); text-decoration: line-through; opacity: .65; }
        .check-dot { width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; flex-shrink: 0; }
        .check-dot.done { background: var(--green); color: var(--white); }
        .check-dot.todo { background: var(--white); border: 2px solid var(--orange2); }

        /* Danger zone */
        .danger-card { background: var(--white); border-radius: 18px; border: 1.5px solid #FFCDD2; overflow: hidden; }
        .danger-card .card-head { background: var(--red-bg); border-bottom-color: #FFCDD2; }
        .danger-card .card-head h3 { color: var(--red); }
        .danger-item-row { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #FFCDD2; gap: 16px; flex-wrap: wrap; }
        .danger-item-row:last-child { border-bottom: none; }
        .danger-item-row h4 { font-size: 0.88rem; font-weight: 800; color: var(--text); }
        .danger-item-row p  { font-size: 0.78rem; color: var(--muted); font-weight: 600; margin-top: 2px; }

        /* Upload area */
        .upload-area { border: 2px dashed var(--orange2); border-radius: 12px; padding: 20px; text-align: center; cursor: pointer; transition: background .2s; background: #FFFAF5; }
        .upload-area:hover { background: #FFF3E0; }
        .upload-area p { font-size: 0.82rem; font-weight: 700; color: var(--muted); margin-top: 6px; }
        .upload-icon { font-size: 1.8rem; }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(61,31,10,.5); z-index: 200; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
        .modal-overlay.open { display: flex; }
        .modal-box { background: var(--white); border-radius: 20px; padding: 30px; width: 420px; max-width: 95vw; box-shadow: 0 24px 60px rgba(0,0,0,.18); animation: mIn .2s ease; }
        @keyframes mIn { from { transform: translateY(14px); opacity: 0; } to { transform: none; opacity: 1; } }
        .modal-box h3 { font-family: 'Fredoka One', cursive; font-size: 1.2rem; margin-bottom: 8px; }
        .modal-box p  { font-size: 0.85rem; color: var(--muted); font-weight: 600; margin-bottom: 18px; line-height: 1.6; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }

        @media (max-width: 860px) { .two-col { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; } .hero-completion { display: none; } }
    </style>
</head>
<body>

<!-- ════ SIDEBAR ════ -->
<aside class="sidebar">
    <div class="sb-logo" style="display: flex; justify-content: center; align-items: center;">
        <a href="{{ route('home') }}">Fur<span>ever</span>🐾</a>
    </div>
    
    <div class="sb-profile">
        <div class="sb-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <div class="sb-user-name">{{ auth()->user()->name }}</div>
            <div class="sb-user-email">{{ auth()->user()->email }}</div>
        </div>
       
    </div>

    <nav class="sb-nav">
        <a href="{{ route('user.dashboard') }}" class="sb-link">
         Dashboard
        </a>
        <a href="{{ route('animals.index') }}" class="sb-link">
         Semua Hewan
        </a>
        <a href="{{ route('adoptions.history') }}" class="sb-link">
         Riwayat Adopsi
        </a>
        <a href="{{ route('wishlist.index') }}" class="sb-link">
    Hewan Favorit
</a>
        <a href="{{ route('user.settings') }}" class="sb-link active">
        Pengaturan
        </a>
    </nav>

    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><span>🚪</span> Keluar</button>
        </form>
    </div>
</aside>

<!-- ════ MAIN ════ -->
<div class="main">

    <div class="page-header">
        <h1>Pengaturan Akun</h1>
        <p>Lengkapi profil dan kelola keamanan akunmu</p>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="alert success">✓ Profil berhasil diperbarui!</div>
    @endif
    @if(session('status') === 'password-updated')
        <div class="alert success">✓ Password berhasil diubah!</div>
    @endif
    @if(session('success'))
        <div class="alert success">✓ {{ session('success') }}</div>
    @endif

    @php
        $user = auth()->user();
        $checks = [
            'Nomor telepon'    => !empty($user->phone),
            'Alamat rumah'     => !empty($user->address),
            'Info kondisi rumah' => !is_null($user->home_type),
            'Dokumen pendukung' => !empty($user->id_document),
        ];
        $done = collect($checks)->filter()->count();
        $total = count($checks);
        $pct  = $total > 0 ? round($done / $total * 100) : 0;
        $circumference = 283;
        $offset = $circumference - ($pct / 100 * $circumference);
    @endphp

    <!-- Profile Hero -->
    <div class="profile-hero">
        <div class="hero-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="hero-info">
            <h2>{{ $user->name }}</h2>
            <div class="email">{{ $user->email }}</div>
            <div class="hero-meta">
                <div class="hero-meta-item">Bergabung: <strong>{{ $user->created_at->format('d M Y') }}</strong></div>
                <div class="hero-meta-item">Profil: <strong>{{ $pct }}% lengkap</strong></div>
            </div>
        </div>
        <div class="hero-completion">
            <div class="ring-mini">
                <svg width="70" height="70" viewBox="0 0 70 70">
                    <circle class="ring-bg" cx="35" cy="35" r="28" stroke-width="8" fill="none" stroke="#F5ECD7"/>
                    <circle cx="35" cy="35" r="28" stroke-width="8" fill="none"
                        stroke="{{ $pct == 100 ? '#2E7D32' : '#E8742A' }}"
                        stroke-linecap="round"
                        stroke-dasharray="{{ round(28 * 2 * 3.14159, 0) }}"
                        stroke-dashoffset="{{ round(28 * 2 * 3.14159 * (1 - $pct/100), 0) }}"
                        style="transition:.6s"/>
                </svg>
                <div class="ring-text">
                    <span class="ring-pct">{{ $pct }}%</span>
                    <span class="ring-sub">Lengkap</span>
                </div>
            </div>
            <span>Kelengkapan</span>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('profil', this)">Profil</button>
        <button class="tab-btn" onclick="switchTab('rumah', this)">Info Rumah</button>
        <button class="tab-btn" onclick="switchTab('dokumen', this)">Dokumen</button>
        <button class="tab-btn" onclick="switchTab('password', this)">Password</button>
        <button class="tab-btn" onclick="switchTab('bahaya', this)">Akun</button>
    </div>

    <!-- ── TAB: PROFIL ── -->
    <div class="tab-panel active" id="tab-profil">
        <div class="two-col">
            <div>
                <div class="card">
                    <div class="card-head">
                        <h3>Informasi Pribadi</h3>
                        <p>Nama, email, dan nomor telepon kamu</p>
                    </div>
                    <form method="POST" action="{{ route('user.settings.update') }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="section" value="profil">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required />
                                @error('name')<p class="form-hint error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required />
                                @error('email')<p class="form-hint error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="tel" name="phone" class="form-control"
                                    placeholder="08xx-xxxx-xxxx"
                                    value="{{ old('phone', $user->phone) }}" />
                                @error('phone')<p class="form-hint error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-group">
                                <label>Alamat Rumah</label>
                                <textarea name="address" class="form-control" rows="3"
                                    placeholder="Tuliskan Alamat Lengkapmu">{{ old('address', $user->address) }}</textarea>
                                @error('address')<p class="form-hint error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="card-foot">
                            <span class="form-hint">Diperbarui {{ $user->updated_at->diffForHumans() }}</span>
                            <button type="submit" class="btn-save">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-head">
                        <h3>Kelengkapan Profil</h3>
                        <p>Lengkapi profil untuk proses adopsi lebih mudah</p>
                    </div>
                    <div class="card-body">
                        <div class="check-list">
                            @foreach($checks as $label => $isDone)
                            <div class="check-item {{ $isDone ? 'done' : '' }}">
                                <div class="check-dot {{ $isDone ? 'done' : 'todo' }}">
                                    {{ $isDone ? '✓' : '' }}
                                </div>
                                {{ $label }}
                            </div>
                            @endforeach
                        </div>

                        @if($pct < 100)
                        <div class="alert warn" style="margin-top:18px;margin-bottom:0">
                            ⚠ Profil belum lengkap. Pengajuan adopsi membutuhkan data yang lengkap.
                        </div>
                        @else
                        <div class="alert success" style="margin-top:18px;margin-bottom:0">
                            ✓ Profil kamu sudah lengkap! Siap untuk mengajukan adopsi.
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <h3>Status Akun</h3>
                        <p>Informasi akun kamu saat ini</p>
                    </div>
                    <div class="card-body" style="padding-top:8px;padding-bottom:8px">
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <h4>Status</h4>
                                <p>Akun kamu aktif</p>
                            </div>
                            <span style="font-size:.78rem;font-weight:800;color:var(--green);background:var(--green-bg);padding:4px 12px;border-radius:50px">Aktif</span>
                        </div>
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <h4>Verifikasi Email</h4>
                                <p>{{ $user->email }}</p>
                            </div>
                            @if($user->email_verified_at)
                                <span style="font-size:.78rem;font-weight:800;color:#1565C0;background:#E3F2FD;padding:4px 12px;border-radius:50px">Terverifikasi</span>
                            @else
                                <span style="font-size:.78rem;font-weight:800;color:var(--red);background:var(--red-bg);padding:4px 12px;border-radius:50px">Belum</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── TAB: INFO RUMAH ── -->
    <div class="tab-panel" id="tab-rumah">
        <div class="two-col">
            <div class="card">
                <div class="card-head">
                    <h3>Kondisi Rumah</h3>
                    <p>Info ini membantu kami mencocokkan hewan yang tepat untukmu</p>
                </div>
                <form method="POST" action="{{ route('user.settings.update') }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="section" value="rumah">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tipe Hunian</label>
                            <select name="home_type" class="form-control">
                                <option value="">-- Pilih tipe hunian --</option>
                                @foreach(['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'kost' => 'Kost', 'lainnya' => 'Lainnya'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('home_type', $user->home_type) === $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('home_type')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Punya Halaman / Yard?</label>
                            <select name="has_yard" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="1" {{ old('has_yard', $user->has_yard) == 1 ? 'selected' : '' }}>Ada</option>
                                <option value="0" {{ old('has_yard', $user->has_yard) === '0' ? 'selected' : '' }}>Tidak ada</option>
                            </select>
                            @error('has_yard')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Punya Hewan Peliharaan Lain?</label>
                            <select name="has_other_pets" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="1" {{ old('has_other_pets', $user->has_other_pets) == 1 ? 'selected' : '' }}>Ada hewan lain</option>
                                <option value="0" {{ old('has_other_pets', $user->has_other_pets) === '0' ? 'selected' : '' }}>Tidak ada</option>
                            </select>
                            @error('has_other_pets')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Catatan Kondisi Rumah</label>
                            <textarea name="home_notes" class="form-control" rows="4"
                                placeholder="Ceritakan kondisi rumah kamu, seperti ukuran, lingkungan sekitar, dll.">{{ old('home_notes', $user->home_notes) }}</textarea>
                            @error('home_notes')<p class="form-hint error">{{ $message }}</p>@enderror
                            <p class="form-hint">Info tambahan yang membantu proses seleksi adopsi</p>
                        </div>
                    </div>
                    <div class="card-foot">
                        <span></span>
                        <button type="submit" class="btn-save">Simpan Info Rumah</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-head">
                    <h3>Mengapa Info Ini Penting?</h3>
                    <p>Membantu kami menemukan hewan yang cocok</p>
                </div>
                <div class="card-body">
                    @foreach([
                        ['', 'Tipe Hunian', 'Beberapa hewan butuh ruang lebih luas, seperti anjing besar yang aktif'],
                        ['', 'Halaman', 'Hewan tertentu sangat senang bila ada ruang outdoor untuk bermain'],
                        ['', 'Hewan Lain', 'Kami perlu tau apakah hewan baru akan cocok dengan yang sudah ada'],
                        ['', 'Catatan', 'Detail tambahan membantu admin menilai kesiapan adopsimu'],
                    ] as [$icon, $title, $desc])
                    <div class="toggle-row">
                        <div class="toggle-info">
                            <h4>{{ $icon }} {{ $title }}</h4>
                            <p>{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- ── TAB: DOKUMEN ── -->
    <div class="tab-panel" id="tab-dokumen">
        <div class="two-col">
            <div class="card">
                <div class="card-head">
                    <h3>Dokumen Pendukung</h3>
                    <p>Upload KTP atau dokumen identitas untuk verifikasi adopsi</p>
                </div>
                <form method="POST" action="{{ route('user.settings.update') }}" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <input type="hidden" name="section" value="dokumen">
                    <div class="card-body">
                        @if(!empty($user->id_document))
                        <div class="alert success">
                            ✓ Dokumen sudah diupload.
                            <a href="{{ asset('storage/'.$user->id_document) }}" target="_blank" style="color:var(--green);margin-left:4px">Lihat →</a>
                        </div>
                        @endif

                        <div class="form-group">
                            <label>Dokumen Identitas (KTP/SIM/Passport)</label>
                            <div class="upload-area" onclick="document.getElementById('id_document').click()">
                               
                                <p>Klik untuk upload dokumen<br><span style="font-size:.72rem">JPG, PNG, PDF — Maks. 2MB</span></p>
                            </div>
                            <input type="file" id="id_document" name="id_document" accept=".jpg,.jpeg,.png,.pdf" style="display:none" onchange="showFileName(this)"/>
                            <p class="form-hint" id="file-name-id">{{ !empty($user->id_document) ? basename($user->id_document) : 'Belum ada file dipilih' }}</p>
                            @error('id_document')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-group">
                            <label>Foto Rumah (Opsional)</label>
                            <div class="upload-area" onclick="document.getElementById('home_photo').click()">
                              
                                <p>Klik untuk upload foto rumah<br><span style="font-size:.72rem">JPG, PNG — Maks. 2MB</span></p>
                            </div>
                            <input type="file" id="home_photo" name="home_photo" accept=".jpg,.jpeg,.png" style="display:none" onchange="showFileNameHome(this)"/>
                            <p class="form-hint" id="file-name-home">{{ !empty($user->home_photo) ? basename($user->home_photo) : 'Belum ada file dipilih' }}</p>
                            @error('home_photo')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="card-foot">
                        <span class="form-hint">File tersimpan aman dan hanya dilihat admin</span>
                        <button type="submit" class="btn-save">Upload Dokumen</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-head">
                    <h3>Panduan Dokumen</h3>
                    <p>Pastikan dokumen memenuhi syarat berikut</p>
                </div>
                <div class="card-body">
                    @foreach([
                        ['✅', 'Dokumen masih berlaku (tidak expired)'],
                        ['✅', 'Foto jelas dan tidak buram'],
                        ['✅', 'Nama pada dokumen sesuai dengan nama akun'],
                        ['✅', 'Ukuran file tidak melebihi 2MB'],
                        ['✅', 'Format: JPG, PNG, atau PDF'],
                    ] as [$icon, $tip])
                    <div class="toggle-row">
                        <div class="toggle-info"><h4>{{ $icon }} {{ $tip }}</h4></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- ── TAB: PASSWORD ── -->
    <div class="tab-panel" id="tab-password">
        <div class="two-col">
            <div class="card">
                <div class="card-head">
                    <h3>Ubah Password</h3>
                    <p>Gunakan password yang kuat dan tidak mudah ditebak</p>
                </div>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>Password Saat Ini</label>
                            <div class="input-group">
                                <input type="password" id="pw_cur" name="current_password" class="form-control" placeholder="••••••••" />
                                <button type="button" class="eye-btn" onclick="togglePw('pw_cur',this)">👁</button>
                            </div>
                            @error('current_password','updatePassword')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="pw_new" name="password" class="form-control" placeholder="Min. 8 karakter" />
                                <button type="button" class="eye-btn" onclick="togglePw('pw_new',this)">👁</button>
                            </div>
                            @error('password','updatePassword')<p class="form-hint error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="pw_conf" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" />
                                <button type="button" class="eye-btn" onclick="togglePw('pw_conf',this)">👁</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-foot">
                        <span></span>
                        <button type="submit" class="btn-save">Simpan Password</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-head"><h3>Tips Password Aman</h3><p></p></div>
                <div class="card-body">
                    @foreach([
                        'Minimal 8 karakter',
                        'Kombinasi huruf besar & kecil',
                        'Sertakan angka dan simbol',
                        'Jangan pakai tanggal lahir',
                        'Ganti setiap 3–6 bulan',
                    ] as $tip)
                    <div class="toggle-row">
                        <div class="toggle-info"><h4>✅ {{ $tip }}</h4></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- ── TAB: AKUN / BAHAYA ── -->
    <div class="tab-panel" id="tab-bahaya">
        <div class="danger-card">
            <div class="card-head">
                <h3>Zona Bahaya</h3>
                <p>Tindakan di bawah ini bersifat permanen dan tidak bisa dibatalkan</p>
            </div>
            <div class="danger-item-row">
                <div>
                    <h4>Hapus Akun</h4>
                    <p>Semua data kamu termasuk riwayat adopsi dan wishlist akan dihapus permanen.</p>
                </div>
                <button class="btn-danger" onclick="document.getElementById('modal-hapus').classList.add('open')">
                    🗑 Hapus Akun
                </button>
            </div>
        </div>
    </div>

</div>{{-- /main --}}

<!-- Modal Hapus Akun -->
<div class="modal-overlay" id="modal-hapus">
    <div class="modal-box">
        <h3 style="color:var(--red)">⚠ Hapus Akun</h3>
        <p>Tindakan ini tidak bisa dibatalkan. Semua data akan dihapus permanen. Masukkan password kamu untuk konfirmasi.</p>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf @method('DELETE')
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password kamu" required />
                @error('password','userDeletion')<p class="form-hint error">{{ $message }}</p>@enderror
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline" onclick="document.getElementById('modal-hapus').classList.remove('open')">Batal</button>
                <button type="submit" class="btn-danger">🗑 Ya, Hapus</button>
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
        const inp = document.getElementById(id);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        btn.textContent = inp.type === 'password' ? '👁' : '🙈';
    }

    function showFileName(input) {
        document.getElementById('file-name-id').textContent = input.files[0]?.name || 'Belum ada file';
    }
    function showFileNameHome(input) {
        document.getElementById('file-name-home').textContent = input.files[0]?.name || 'Belum ada file';
    }

    // Auto-buka tab kalau ada error
    @if($errors->hasBag('updatePassword'))
        switchTab('password', document.querySelectorAll('.tab-btn')[3]);
    @endif
    @if($errors->hasBag('userDeletion'))
        document.getElementById('modal-hapus').classList.add('open');
    @endif

    // Close modal on overlay click
    document.getElementById('modal-hapus').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>

</body>
</html>