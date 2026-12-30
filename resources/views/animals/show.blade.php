<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $animal->name }} — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
            --purple:  #6A1B9A; --purple-bg:#F3E5F5;
            --red:     #C62828; --red-bg:   #FFEBEE;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        /* ── NAV ── */
        nav {
            position: sticky; top: 0; z-index: 100;
            background: var(--white);
            border-bottom: 2px solid var(--warm);
            padding: 0 5%;
            display: flex; align-items: center; justify-content: space-between;
            height: 68px;
        }
        .logo { font-family: 'Fredoka One', cursive; font-size: 1.9rem; color: var(--orange); text-decoration: none; }
        .logo span { color: var(--brown); }
        nav ul { list-style: none; display: flex; gap: 2rem; align-items: center; }
        nav ul a { text-decoration: none; color: var(--brown2); font-weight: 700; font-size: 0.95rem; transition: color .2s; }
        nav ul a:hover { color: var(--orange); }
        .nav-cta { background: var(--orange); color: var(--white) !important; padding: 10px 22px; border-radius: 50px; font-weight: 800 !important; }
        .nav-cta:hover { background: var(--brown) !important; }
        .nav-logout { background: none; border: none; cursor: pointer; font-family: 'Nunito', sans-serif; font-weight: 700; font-size: .95rem; color: var(--brown2); }
        .nav-logout:hover { color: var(--orange); }
        @media (max-width: 768px) { nav ul { display: none; } }

        /* ── PAGE WRAP ── */
        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 32px 5% 60px; }

        /* ── BREADCRUMB ── */
        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.85rem; font-weight: 700; color: var(--muted);
            margin-bottom: 24px;
        }
        .breadcrumb a { color: var(--orange); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb span { color: var(--muted); }

        /* ── MAIN GRID ── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 28px;
            align-items: start;
        }

        /* ── PHOTO SECTION ── */
        .photo-main {
            border-radius: 24px;
            overflow: hidden;
            background: var(--warm);
            aspect-ratio: 4/3;
            display: flex; align-items: center; justify-content: center;
            font-size: 8rem;
            position: relative;
            margin-bottom: 16px;
        }
        .photo-main img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
        }

        .status-badge {
            position: absolute; top: 16px; right: 16px;
            font-size: 0.82rem; font-weight: 800;
            padding: 6px 16px; border-radius: 50px;
        }
        .status-badge.available { background: var(--green-bg); color: var(--green); }
        .status-badge.pending   { background: var(--yellow-bg); color: var(--yellow); }
        .status-badge.adopted   { background: var(--purple-bg); color: var(--purple); }

        /* ── INFO PANEL ── */
        .info-panel {
            background: var(--white);
            border-radius: 24px;
            border: 1.5px solid var(--warm);
            overflow: hidden;
        }

        .info-header {
            padding: 24px 26px 18px;
            border-bottom: 1.5px solid var(--warm);
        }

        .animal-name-big {
            font-family: 'Fredoka One', cursive;
            font-size: 2rem; color: var(--brown);
            margin-bottom: 4px;
        }

        .animal-meta-big {
            font-size: 0.92rem; color: var(--muted); font-weight: 600;
        }

        /* Traits */
        .traits-wrap {
            display: flex; flex-wrap: wrap; gap: 8px;
            padding: 16px 26px;
            border-bottom: 1.5px solid var(--warm);
        }
        .trait-chip {
            font-size: 0.78rem; font-weight: 800;
            padding: 5px 13px; border-radius: 50px;
            background: #FFF3E0; color: var(--orange);
            border: 1.5px solid var(--orange2);
        }

        /* Detail rows */
        .detail-rows { padding: 16px 26px; border-bottom: 1.5px solid var(--warm); }

        .detail-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 9px 0;
            border-bottom: 1px solid #FAF3E8;
            font-size: 0.88rem;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row-label { color: var(--muted); font-weight: 700; }
        .detail-row-val { font-weight: 800; color: var(--brown); }

        /* Health badges */
        .health-badge {
            font-size: 0.72rem; font-weight: 800;
            padding: 3px 10px; border-radius: 50px;
        }
        .health-badge.yes { background: var(--green-bg); color: var(--green); }
        .health-badge.no  { background: var(--red-bg);   color: var(--red); }
        .health-badge.partial { background: var(--yellow-bg); color: var(--yellow); }

        /* Adopt CTA area */
        .adopt-cta { padding: 20px 26px; }

        .btn-adopt {
            display: block; text-align: center;
            background: var(--orange); color: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800; font-size: 1rem;
            padding: 14px; border-radius: 50px;
            text-decoration: none; border: none; cursor: pointer;
            transition: background .2s, transform .15s;
            width: 100%;
        }
        .btn-adopt:hover { background: var(--brown); transform: translateY(-1px); }

        .btn-wishlist {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; margin-top: 10px;
            background: transparent; color: var(--brown2);
            font-family: 'Nunito', sans-serif;
            font-weight: 800; font-size: 0.9rem;
            padding: 12px; border-radius: 50px;
            border: 2px solid var(--warm);
            cursor: pointer; transition: all .18s;
            text-decoration: none;
        }
        .btn-wishlist:hover { border-color: var(--orange); color: var(--orange); }
        .btn-wishlist.wishlisted { border-color: #E91E63; color: #E91E63; background: #FFF0F5; }

        .btn-disabled {
            display: block; text-align: center;
            background: var(--warm); color: var(--muted);
            font-weight: 800; font-size: 1rem;
            padding: 14px; border-radius: 50px;
            border: none; width: 100%; cursor: not-allowed;
        }

        .login-cta {
            background: var(--warm);
            border-radius: 14px;
            padding: 16px;
            text-align: center;
            margin-top: 4px;
        }
        .login-cta p { font-size: 0.85rem; font-weight: 700; color: var(--muted); margin-bottom: 10px; }
        .login-cta a {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--orange); color: var(--white);
            font-weight: 800; font-size: 0.88rem;
            padding: 9px 22px; border-radius: 50px;
            text-decoration: none; transition: background .2s;
        }
        .login-cta a:hover { background: var(--brown); }

        /* ── DESCRIPTION SECTION ── */
        .desc-section {
            margin-top: 24px;
        }

        .section-card {
            background: var(--white);
            border-radius: 20px;
            border: 1.5px solid var(--warm);
            padding: 22px 24px;
            margin-bottom: 16px;
        }
        .section-card:last-child { margin-bottom: 0; }

        .section-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.05rem; color: var(--brown);
            margin-bottom: 12px;
            display: flex; align-items: center; gap: 8px;
        }

        .desc-text {
            font-size: 0.92rem; color: var(--text);
            font-weight: 600; line-height: 1.75;
        }

        .special-needs-box {
            background: var(--yellow-bg);
            border: 1.5px solid #FFE082;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.88rem; font-weight: 700; color: var(--yellow);
        }

        /* ── ADOPTION MODAL ── */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 200;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity .25s;
        }
        .modal-overlay.open { opacity: 1; pointer-events: all; }

        .modal {
            background: var(--white);
            border-radius: 24px;
            width: 100%; max-width: 500px;
            max-height: 90vh; overflow-y: auto;
            padding: 32px;
            transform: translateY(20px);
            transition: transform .25s;
            margin: 20px;
        }
        .modal-overlay.open .modal { transform: translateY(0); }

        .modal-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.5rem; color: var(--brown);
        }
        .modal-sub { font-size: 0.85rem; color: var(--muted); font-weight: 600; margin-top: 2px; }

        .modal-close {
            background: var(--warm); border: none; cursor: pointer;
            width: 32px; height: 32px; border-radius: 50%;
            font-size: 1rem; color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            transition: background .18s;
            flex-shrink: 0;
        }
        .modal-close:hover { background: var(--orange); color: var(--white); }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 0.85rem; font-weight: 800;
            color: var(--brown); margin-bottom: 7px;
        }
        .form-label .req { color: var(--orange); }
        .form-textarea {
            width: 100%; padding: 11px 14px;
            border: 2px solid var(--warm); border-radius: 12px;
            font-family: 'Nunito', sans-serif; font-size: 0.9rem;
            font-weight: 600; color: var(--text);
            outline: none; resize: vertical; min-height: 90px;
            transition: border-color .2s;
        }
        .form-textarea:focus { border-color: var(--orange); box-shadow: 0 0 0 4px rgba(232,116,42,.08); }
        .form-textarea::placeholder { color: var(--muted); }

        .modal-info {
            background: var(--cream);
            border-radius: 12px; padding: 14px 16px;
            font-size: 0.82rem; font-weight: 600; color: var(--muted);
            line-height: 1.6; margin-bottom: 20px;
        }
        .modal-info strong { color: var(--brown2); }

        .btn-modal-submit {
            width: 100%; padding: 13px;
            background: var(--orange); color: var(--white);
            border: none; border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800; font-size: 0.95rem;
            cursor: pointer; transition: background .2s;
        }
        .btn-modal-submit:hover { background: var(--brown); }

        /* Alert flash */
        .flash-alert {
            padding: 12px 18px; border-radius: 12px;
            font-size: 0.88rem; font-weight: 700;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px;
        }
        .flash-alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }
        .flash-alert.error   { background: var(--red-bg);   color: var(--red);   border: 1px solid #FFCDD2; }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <a href="{{ route('home') }}" class="logo">Fur<span>ever</span> 🐾</a>
    <ul>
        <li><a href="{{ route('animals.index') }}">Semua Hewan</a></li>
        <li><a href="{{ route('home') }}#how-it-works">Cara Adopsi</a></li>
        @auth
            <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            @if(auth()->user()->is_admin)
            <li><a href="{{ route('wishlist.index') }}">Favorit</a></li>
                <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
            @endif
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="nav-logout">Keluar</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}" class="nav-cta">Daftar Gratis</a></li>
        @endauth
    </ul>
</nav>

<div class="page-wrap">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        @auth
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('home') }}">Beranda</a>
        @endauth
        <span>›</span>
        <a href="{{ route('animals.index') }}">Semua Hewan</a>
        <span>›</span>
        <span>{{ $animal->name }}</span>
    </div>

    @if(session('success'))
        <div class="flash-alert success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash-alert error">✕ {{ session('error') }}</div>
    @endif

    <div class="detail-grid">

        <!-- ── KOLOM KIRI: Foto + Deskripsi ── -->
        <div>
            <!-- Foto -->
            <div class="photo-main">
                @if($animal->photo)
                    <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                @else
                    {{ match(strtolower($animal->species)) {
                        'kucing'=>'🐱','anjing'=>'🐕','kelinci'=>'🐰','burung'=>'🦜',default=>'🐾'
                    } }}
                @endif
                <span class="status-badge {{ $animal->status }}">
                    {{ match($animal->status) {
                        'available'=>'✦ Tersedia',
                        'pending'  =>'⏳ Sedang Diproses',
                        'adopted'  =>'✓ Sudah Diadopsi',
                        default    =>'✦ Tersedia'
                    } }}
                </span>
            </div>

            <!-- Deskripsi -->
            <div class="desc-section">
                <div class="section-card">
                    <div class="section-title">📖 Tentang {{ $animal->name }}</div>
                    <p class="desc-text">{{ $animal->description }}</p>
                </div>

                @if($animal->special_needs)
                <div class="section-card">
                    <div class="section-title">⚠️ Kebutuhan Khusus</div>
                    <div class="special-needs-box">{{ $animal->special_needs }}</div>
                </div>
                @endif

                @if($animal->health_notes)
                <div class="section-card">
                    <div class="section-title">🏥 Catatan Kesehatan</div>
                    <p class="desc-text">{{ $animal->health_notes }}</p>
                </div>
                @endif

                @if($animal->location || $animal->shelter_name)
                <div class="section-card">
                    <div class="section-title">📍 Lokasi Shelter</div>
                    <p class="desc-text">
                        @if($animal->shelter_name)<strong>{{ $animal->shelter_name }}</strong><br>@endif
                        @if($animal->location){{ $animal->location }}@endif
                    </p>
                </div>
                @endif
            </div>
        </div>

        <!-- ── KOLOM KANAN: Info + Adopsi ── -->
        <div>
            <div class="info-panel">

                <!-- Header -->
                <div class="info-header">
                    <div class="animal-name-big">{{ $animal->name }}</div>
                    <div class="animal-meta-big">
                        {{ $animal->breed ?? $animal->species }} · {{ $animal->age }} {{ $animal->age_unit ?? 'tahun' }} · {{ ucfirst($animal->gender) }}
                        @if($animal->weight) · {{ $animal->weight }} kg @endif
                    </div>
                </div>

                <!-- Traits -->
                @if(!empty($animal->traits))
                <div class="traits-wrap">
                    @foreach($animal->traits as $trait)
                        <span class="trait-chip">{{ $trait }}</span>
                    @endforeach
                </div>
                @endif

                <!-- Detail rows -->
                <div class="detail-rows">
                    <div class="detail-row">
                        <span class="detail-row-label">Jenis</span>
                        <span class="detail-row-val">{{ ucfirst($animal->species) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Ras</span>
                        <span class="detail-row-val">{{ $animal->breed ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Kelamin</span>
                        <span class="detail-row-val">{{ ucfirst($animal->gender) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Usia</span>
                        <span class="detail-row-val">{{ $animal->age }} {{ $animal->age_unit ?? 'tahun' }}</span>
                    </div>
                    @if($animal->color)
                    <div class="detail-row">
                        <span class="detail-row-label">Warna</span>
                        <span class="detail-row-val">{{ $animal->color }}</span>
                    </div>
                    @endif
                    <div class="detail-row">
                        <span class="detail-row-label">Vaksinasi</span>
                        <span class="detail-row-val">
                            @if($animal->vaccinated == '1')
                                <span class="health-badge yes">✓ Sudah</span>
                            @elseif($animal->vaccinated == 'partial')
                                <span class="health-badge partial">⚠ Sebagian</span>
                            @elseif($animal->vaccinated == '0')
                                <span class="health-badge no">✕ Belum</span>
                            @else
                                <span style="color:var(--muted)">-</span>
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Steril</span>
                        <span class="detail-row-val">
                            @if($animal->sterilized === true)
                                <span class="health-badge yes">✓ Sudah</span>
                            @elseif($animal->sterilized === false)
                                <span class="health-badge no">✕ Belum</span>
                            @else
                                <span style="color:var(--muted)">-</span>
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Ditambahkan</span>
                        <span class="detail-row-val">{{ $animal->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                <!-- CTA -->
                <div class="adopt-cta">
                    @if($animal->status === 'available')

                        @auth
                            @php
                                $alreadyApplied = \App\Models\Adoption::where('user_id', auth()->id())
                                    ->where('animal_id', $animal->id)
                                    ->whereIn('status', ['pending', 'approved'])
                                    ->exists();

                                $isWishlisted = \App\Models\Wishlist::where('user_id', auth()->id())
                                    ->where('animal_id', $animal->id)
                                    ->exists();
                            @endphp

                            @if($alreadyApplied)
                                <button class="btn-disabled">✓ Sudah Mengajukan Adopsi</button>
                            @else
                                <button class="btn-adopt" onclick="openModal()">
                                    Adopsi {{ $animal->name }}
                                </button>
                            @endif

                            <!-- Wishlist button -->
                            <form action="{{ route('wishlist.toggle', $animal->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-wishlist {{ $isWishlisted ? 'wishlisted' : '' }}">
                                    {{ $isWishlisted ? '❤️ Tersimpan di Favorit' : '🤍 Simpan ke Favorit' }}
                                </button>
                            </form>

                        @else
                            <div class="login-cta">
                                <p>Masuk untuk mengajukan adopsi atau menyimpan ke favorit.</p>
                                <a href="{{ route('login') }}">Masuk Sekarang</a>
                            </div>
                        @endauth

                    @elseif($animal->status === 'pending')
                        <button class="btn-disabled">⏳ Sedang Dalam Proses Adopsi</button>
                    @else
                        <button class="btn-disabled">✓ Hewan Ini Sudah Diadopsi</button>
                    @endif
                </div>

            </div>
        </div>

    </div>
</div>

<!-- ── ADOPTION MODAL ── -->
<div class="modal-overlay" id="adoptModal">
    <div class="modal">
        <div class="modal-header">
            <div>
                <div class="modal-title">Adopsi {{ $animal->name }}</div>
                <div class="modal-sub">{{ $animal->breed ?? $animal->species }} · {{ $animal->age }} {{ $animal->age_unit ?? 'thn' }} · {{ ucfirst($animal->gender) }}</div>
            </div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <div class="modal-info">
            <strong>Proses adopsi:</strong> Setelah kamu mengajukan, admin Furever akan meninjau pengajuanmu dalam 1–2 hari kerja. Kamu bisa memantau status di dashboard.
        </div>

        <form action="{{ route('adoptions.store', $animal->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="message">
                    Ceritakan Sedikit Tentang Dirimu <span class="req">*</span>
                </label>
                <textarea name="message" id="message" class="form-textarea" required
                    placeholder="Kenapa kamu ingin mengadopsi {{ $animal->name }}? Bagaimana kondisi rumahmu? Apakah sudah punya hewan lain?">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn-modal-submit">
                Kirim Pengajuan Adopsi
            </button>
        </form>
    </div>
</div>

<script>
    function openModal()  {
        document.getElementById('adoptModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('adoptModal').classList.remove('open');
        document.body.style.overflow = '';
    }
    // Tutup modal kalau klik overlay
    document.getElementById('adoptModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    // ESC
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    // Auto-open modal kalau ada error (validasi gagal)
    @if($errors->any()) openModal(); @endif
</script>

</body>
</html>