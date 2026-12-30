<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furever — Temukan Sahabat Berbulumu</title>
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
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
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
        .logo { font-family: 'Fredoka One', cursive; font-size: 1.9rem; color: var(--orange); letter-spacing: 1px; text-decoration: none; }
        .logo span { color: var(--brown); }
        nav ul { list-style: none; display: flex; gap: 2rem; }
        nav ul a { text-decoration: none; color: var(--brown2); font-weight: 700; font-size: 0.95rem; transition: color .2s; }
        nav ul a:hover { color: var(--orange); }
        .nav-cta { background: var(--orange); color: var(--white) !important; padding: 10px 22px; border-radius: 50px; font-weight: 800 !important; transition: background .2s, transform .15s !important; }
        .nav-cta:hover { background: var(--brown) !important; color: var(--white) !important; transform: scale(1.04); }

        /* ── HERO ── */
        .hero {
            position: relative;
            height: calc(100vh - 68px); 
            padding: 0 0 0 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: stretch;
            gap: 0;
            overflow: hidden;
            background: radial-gradient(circle at 80% 20%, rgba(232,116,42,.08) 0%, transparent 50%),
                        radial-gradient(circle at 10% 80%, rgba(245,147,64,.07) 0%, transparent 50%),
                        var(--cream);
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(to bottom, rgba(253, 246, 237, 0) 0%, var(--cream) 100%);
            z-index: 4;
            pointer-events: none;
        }

        .hero-text {
            padding-right: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center; 
        }
        .hero-text h1 { font-family: 'Fredoka One', cursive; font-size: clamp(2.5rem, 4.5vw, 3.8rem); line-height: 1.15; color: var(--brown); margin-bottom: 1.2rem; }
        .hero-text h1 .accent { color: var(--orange); }
        .hero-text p { font-size: 1.15rem; line-height: 1.75; color: var(--muted); margin-bottom: 2rem; max-width: 480px; font-weight: 600; }
        .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-primary { background: var(--orange); color: var(--white); padding: 14px 32px; border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: background .2s, transform .15s; border: none; cursor: pointer; }
        .btn-primary:hover { background: var(--brown); transform: translateY(-2px); }
        .btn-outline { background: transparent; color: var(--brown); padding: 14px 32px; border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 2.5px solid var(--brown2); transition: border-color .2s, color .2s, transform .15s; }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); transform: translateY(-2px); }
        .hero-stats { display: flex; gap: 2rem; margin-top: 2.5rem; }
        .stat-item { text-align: left; }
        .stat-num { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--orange); display: block; line-height: 1; }
        .stat-label { font-size: 0.82rem; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }

        .hero-visual {
            position: relative;
            overflow: hidden;
            height: 100%;
            background: var(--warm);
        }

        .hero-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--cream) 0%, rgba(253, 246, 237, 0) 0%),
                        linear-gradient(to bottom, rgba(253, 246, 237, 0) 50%, var(--cream) 100%);
            pointer-events: none;
            z-index: 2;
        }

        .hero-visual > img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            z-index: 1;
        }

        .hero-visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(253,246,237,0) 40%,
                rgba(123,63,26,.18) 100%
            );
            pointer-events: none;
            z-index: 1;
        }

        .hero-badge {
            position: absolute;
            background: var(--white);
            border-radius: 16px;
            padding: 12px 18px;
            box-shadow: 0 8px 28px var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--brown2);
            z-index: 5; 
        }

        .hero-badge-icon { font-size: 1.5rem; line-height: 1; }
        .hero-badge-sub  { font-size: 0.72rem; color: var(--muted); font-weight: 600; }
        .hero-badge-main { font-size: 0.92rem; font-weight: 800; color: var(--brown); }

        .hero-badge.b1 { top: 28px;  left: 28px; }
        .hero-badge.b2 { top: 28px;  right: 28px; }
        .hero-badge.b3 { bottom: 28px; left: 50%; transform: translateX(-50%); white-space: nowrap; }

        /* ── SECTION HEADERS ── */
        .section-header { text-align: center; margin-bottom: 3rem; }
        .section-eyebrow { font-size: 0.82rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--orange); margin-bottom: 10px; display: block; }
        .section-header h2 { font-family: 'Fredoka One', cursive; font-size: clamp(2rem, 3.5vw, 2.8rem); color: var(--brown); line-height: 1.2; }
        .section-header p { color: var(--muted); font-size: 1.05rem; font-weight: 600; margin-top: 10px; max-width: 520px; margin-left: auto; margin-right: auto; }

        /* ── ANIMALS SECTION ── */
        .section { padding: 80px 5%; }

        .animals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        /* ── ANIMAL CARD ── */
        .animal-card {
            background: var(--white);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 4px 20px var(--shadow);
            transition: transform .25s, box-shadow .25s;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        .animal-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(123,63,26,.18); }

        .animal-card-img {
            height: 190px;
            background: var(--warm);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .animal-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .animal-card-img .img-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .animal-card-img .img-placeholder .ph-emoji { font-size: 5rem; line-height: 1; }
        .animal-card-img .img-placeholder .ph-label { font-size: 0.72rem; font-weight: 800; color: var(--muted); background: rgba(255,255,255,.7); padding: 3px 10px; border-radius: 50px; }

        .animal-card-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .animal-card-body h3 { font-family: 'Fredoka One', cursive; font-size: 1.3rem; color: var(--brown); margin-bottom: 4px; }
        .animal-meta { font-size: 0.84rem; color: var(--muted); font-weight: 600; margin-bottom: 12px; }
        .animal-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 14px; }
        .tag { font-size: 0.75rem; font-weight: 800; padding: 4px 11px; border-radius: 50px; background: var(--warm); color: var(--brown2); }

        .adopt-btn {
            display: block;
            text-align: center;
            background: var(--orange);
            color: var(--white);
            font-weight: 800;
            font-size: 0.9rem;
            padding: 10px;
            border-radius: 50px;
            text-decoration: none;
            transition: background .2s;
            margin-top: auto;
        }
        .adopt-btn:hover { background: var(--brown); }

        /* ── FILTER TABS ── */
        .filter-bar { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem; }
        .filter-btn { background: var(--white); border: 2px solid var(--warm); color: var(--brown2); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.9rem; padding: 9px 22px; border-radius: 50px; cursor: pointer; transition: all .2s; }
        .filter-btn:hover, .filter-btn.active { background: var(--orange); border-color: var(--orange); color: var(--white); }

        /* ── HOW IT WORKS ── */
        .how-section { background: var(--white); padding: 80px 5%; }
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 1rem; }
        .step-card { text-align: center; padding: 32px 24px; border-radius: 22px; background: var(--cream); position: relative; }
        .step-icon { width: 72px; height: 72px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 18px; }
        .step-num { position: absolute; top: 18px; right: 22px; font-family: 'Fredoka One', cursive; font-size: 2.2rem; color: var(--brown); line-height: 1; }
        .step-card h3 { font-family: 'Fredoka One', cursive; font-size: 1.25rem; color: var(--brown); margin-bottom: 8px; }
        .step-card p { font-size: 0.9rem; color: var(--muted); font-weight: 600; line-height: 1.65; }

        /* ── TESTIMONIALS ── */
        .testimonials-section { padding: 80px 5%; background: var(--cream); }
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        /* Perbaikan: Tambah flexbox ke card supaya isinya bisa merenggang menyesuaikan ruang */
        .testi-card { background: var(--white); border-radius: 22px; padding: 28px; box-shadow: 0 4px 20px var(--shadow); display: flex; flex-direction: column; }
        /* Perbaikan: Tambah flex-grow supaya porsi quote mengisi ruang kosong */
        .testi-quote { font-size: 1rem; color: var(--text); font-weight: 600; line-height: 1.7; margin-bottom: 20px; font-style: italic; flex-grow: 1; }
        /* Perbaikan: margin-top: auto untuk mendorong avatar & nama terus ke bawah */
        .testi-author { display: flex; align-items: center; gap: 12px; margin-top: auto; }
        .testi-avatar { width: 44px; height: 44px; border-radius: 50%; background: var(--warm); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .testi-name { font-weight: 800; font-size: 0.95rem; color: var(--brown); }
        .testi-pet { font-size: 0.8rem; color: var(--muted); font-weight: 600; }
        .stars { color: var(--orange2); font-size: 0.85rem; margin-bottom: 12px; }

        /* ── CTA ── */
        .cta-section { background: var(--brown); padding: 80px 5%; text-align: center; position: relative; overflow: hidden; }
        .cta-section::before { content: '🐾'; position: absolute; font-size: 18rem; opacity: 0.04; top: -3rem; left: -3rem; pointer-events: none; }
        .cta-section::after  { content: '🐾'; position: absolute; font-size: 18rem; opacity: 0.04; bottom: -3rem; right: -3rem; pointer-events: none; transform: rotate(30deg); }
        .cta-section h2 { font-family: 'Fredoka One', cursive; font-size: clamp(2.2rem, 4vw, 3.2rem); color: var(--white); margin-bottom: 1rem; position: relative; }
        .cta-section p { color: rgba(255,255,255,.75); font-size: 1.1rem; font-weight: 600; margin-bottom: 2.2rem; position: relative; }
        .cta-section .btn-primary { background: var(--orange); font-size: 1.05rem; padding: 16px 38px; position: relative; }
        .cta-section .btn-primary:hover { background: var(--orange2); }

        /* ── FOOTER ── */
        footer { background: var(--text); padding: 48px 5% 32px; color: rgba(255,255,255,.6); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem; }
        .footer-brand .logo { font-size: 1.8rem; }
        .footer-brand p { margin-top: 12px; font-size: 0.9rem; line-height: 1.65; max-width: 260px; }
        footer h4 { color: var(--white); font-weight: 800; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px; }
        footer ul { list-style: none; }
        footer ul li { margin-bottom: 8px; }
        footer ul a { text-decoration: none; color: rgba(255,255,255,.55); font-size: 0.9rem; font-weight: 600; transition: color .2s; }
        footer ul a:hover { color: var(--orange2); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.1); padding-top: 20px; text-align: center; font-size: 0.85rem; }
        .footer-bottom a { color: var(--orange2); text-decoration: none; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .hero { grid-template-columns: 1fr; text-align: center; padding: 50px 5%; height: auto; }
            .hero-visual { display: none; }
            .hero-btns { justify-content: center; }
            .hero-stats { justify-content: center; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            nav ul { display: none; }
        }
        @media (max-width: 480px) { .footer-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">Fur<span>ever</span> 🐾</a>
    <ul>
        <li><a href="{{ route('animals.index') }}">Semua Hewan</a></li>
        <li><a href="#how-it-works">Cara Adopsi</a></li>
        @auth
            <li><a href="{{ route('adoptions.history') }}">Riwayat Adopsi</a></li>
            @if(auth()->user()->is_admin)
                <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
            @endif
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="filter-btn" style="border:none;cursor:pointer">Keluar</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}" class="nav-cta">Daftar Gratis</a></li>
        @endauth
    </ul>
</nav>

<section class="hero">
    <div class="hero-text">
        <h1>Berikan <span class="accent">Rumah</span><br>untuk Sahabat<br>Berbulumu 🐾</h1>
        <p>Ribuan hewan lucu menunggu keluarga baru. Temukan sahabat setiamu dan mulai kisah adopsi yang penuh cinta bersama Furever.</p>
        <div class="hero-btns">
            <a href="{{ route('animals.index') }}" class="btn-primary">Lihat Hewan Tersedia</a>
            <a href="#how-it-works" class="btn-outline">Cara Kerja Adopsi</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item"><span class="stat-num">50+</span><span class="stat-label">Hewan Tersedia</span></div>
            <div class="stat-item"><span class="stat-num">100+</span><span class="stat-label">Adopsi Berhasil</span></div>
            <div class="stat-item"><span class="stat-num">98%</span><span class="stat-label">Puas Beradopsi</span></div>
        </div>
    </div>

    <div class="hero-visual">
         <img src="{{ asset('build/assets/images/landingpages.jpg') }}" alt="Hewan Furever">

        <div class="hero-visual-overlay"></div>

        <div class="hero-badge b1">
            <span class="hero-badge-icon">🐾</span>
            <div>
                <div class="hero-badge-sub">Tersedia sekarang</div>
                <div class="hero-badge-main">50+ Hewan</div>
            </div>
        </div>

        <div class="hero-badge b2">
            <span class="hero-badge-icon">✅</span>
            <div>
                <div class="hero-badge-sub">Berhasil diadopsi</div>
                <div class="hero-badge-main">100+ Keluarga</div>
            </div>
        </div>

        <div class="hero-badge b3">
            <span class="hero-badge-icon">🏡</span>
            <div>
                <div class="hero-badge-sub">Adopsi 100%</div>
                <div class="hero-badge-main">Gratis & Mudah</div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <span class="section-eyebrow">Mereka Menunggumu !</span>
        <h2>Hewan yang Butuh Rumah</h2>
        <p>Setiap hewan di sini punya kisah dan karakternya masing-masing. Siapa yang cocok untukmu?</p>
    </div>

    <div class="filter-bar">
        <button class="filter-btn active" onclick="filterAnimals('all', this)">Semua</button>
        <button class="filter-btn" onclick="filterAnimals('kucing', this)">Kucing</button>
        <button class="filter-btn" onclick="filterAnimals('anjing', this)">Anjing</button>
        <button class="filter-btn" onclick="filterAnimals('kelinci', this)">Kelinci</button>
        <button class="filter-btn" onclick="filterAnimals('burung', this)">Burung</button>
    </div>

    <div class="animals-grid" id="animals-grid">

        <!-- Card 1 — Mochi -->
        <a href="{{ route('animals.show', 1) }}" class="animal-card" data-type="anjing">
            <div class="animal-card-img">
                <img src="{{ asset('build/assets/images/gooddawg.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
            </div>
            <div class="animal-card-body">
                <h3>Michael J.</h3>
                <div class="animal-meta">German Shepherd · 2 thn · Jantan</div>
                <div class="animal-tags">
                    <span class="tag">Baik</span>
                    <span class="tag">Manja</span>
                    <span class="tag">Terlatih</span>
                </div>
                <span class="adopt-btn">Adopsi Michael J.</span>
            </div>
        </a>

        <!-- Card 2 — Luna -->
        <a href="{{ route('animals.show', 2) }}" class="animal-card" data-type="kucing">
            <div class="animal-card-img">
               <img src="{{ asset('build/assets/images/penar.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
            </div>
            <div class="animal-card-body">
                <h3>Mr. P</h3>
                <div class="animal-meta">Tabby · 3 thn · Jantan</div>
                <div class="animal-tags">
                    <span class="tag">Tenang</span>
                    <span class="tag">Indoor</span>
                    <span class="tag">Manja</span>
                </div>
                <span class="adopt-btn">Adopsi Mr. P</span>
            </div>
        </a>

        <!-- Card 3 — Poppy -->
        <a href="{{ route('animals.show', 3) }}" class="animal-card" data-type="kelinci">
            <div class="animal-card-img">
                <img src="{{ asset('build/assets/images/minirabbit.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
            </div>
            <div class="animal-card-body">
                <h3>Poppy</h3>
                <div class="animal-meta">Kelinci Mini · 1 thn · Betina</div>
                <div class="animal-tags">
                    <span class="tag">Jinak</span>
                    <span class="tag">Lucu</span>
                    <span class="tag">Low Maintenance</span>
                </div>
                <span class="adopt-btn">Adopsi Poppy</span>
            </div>
        </a>

        <!-- Card 4 — Brownie -->
        <a href="{{ route('animals.show', 4) }}" class="animal-card" data-type="anjing">
            <div class="animal-card-img">
                 <img src="{{ asset('build/assets/images/poodle.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
                </div>
            <div class="animal-card-body">
                <h3>Brownie</h3>
                <div class="animal-meta">Poodle · 4 thn · Jantan</div>
                <div class="animal-tags">
                    <span class="tag">Ceria</span>
                    <span class="tag">Pintar</span>
                    <span class="tag">Suka Bermain</span>
                </div>
                <span class="adopt-btn">Adopsi Brownie</span>
            </div>
        </a>

        <!-- Card 5 — Naoya -->
        <a href="{{ route('animals.show', 5) }}" class="animal-card" data-type="kucing">
            <div class="animal-card-img">
                <img src="{{ asset('build/assets/images/naoya.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
            </div>
            <div class="animal-card-body">
                <h3>Naoya</h3>
                <div class="animal-meta">Domestic Shorthair · 2 thn · Jantan</div>
                <div class="animal-tags">
                    <span class="tag">gesit</span>
                    <span class="tag">Aktif</span>
                    <span class="tag">Terlatih</span>
                </div>
                <span class="adopt-btn">Adopsi Naoya</span>
            </div>
        </a>

        <!-- Card 6 — Tweetie -->
        <a href="{{ route('animals.show', 6) }}" class="animal-card" data-type="burung">
            <div class="animal-card-img">
                <img src="{{ asset('build/assets/images/lovebirds.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">
            </div>
            <div class="animal-card-body">
                <h3>Tweetie</h3>
                <div class="animal-meta">Lovebird · 1 thn · Jantan</div>
                <div class="animal-tags">
                    <span class="tag">Jinak</span>
                    <span class="tag">Pintar</span>
                </div>
                <span class="adopt-btn">Adopsi Tweetie </span>
            </div>
        </a>

    </div>

    <div style="text-align:center; margin-top:2.5rem;">
        <a href="{{ route('animals.index') }}" class="btn-outline">Lihat Semua Hewan</a>
    </div>
</section>

<section class="how-section" id="how-it-works">
    <div class="section-header">
        <span class="section-eyebrow">Prosesnya Mudah !</span>
        <h2>Cara Adopsi di Furever</h2>
        <p>Cuma 4 langkah untuk memulai kisah baru bersama sahabat berbulumu!</p>
    </div>
    <div class="steps-grid">
        <div class="step-card"><span class="step-num">01</span><div class="step-icon">🔍</div><h3>Jelajahi Hewan</h3><p>Temukan hewan yang cocok dengan kepribadian dan gaya hidupmu lewat filter yang mudah.</p></div>
        <div class="step-card"><span class="step-num">02</span><div class="step-icon">📋</div><h3>Isi Formulir</h3><p>Lengkapi formulir adopsi singkat. Ceritakan sedikit tentang dirimu dan rumahmu.</p></div>
        <div class="step-card"><span class="step-num">03</span><div class="step-icon">✅</div><h3>Verifikasi Admin</h3><p>Tim kami akan meninjau pengajuanmu dalam 1–2 hari kerja untuk memastikan kecocokan.</p></div>
        <div class="step-card"><span class="step-num">04</span><div class="step-icon">🏡</div><h3>Sambut Hewan Barumu!</h3><p>Setelah disetujui, hewan pilihanmu siap dibawa pulang. Selamat menjadi keluarga baru!</p></div>
    </div>
</section>

<section class="testimonials-section">
    <div class="section-header">
        <span class="section-eyebrow">💛 Cerita Nyata</span>
        <h2>Mereka Sudah Membuktikannya</h2>
    </div>
    <div class="testimonials-grid">
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-quote">"Prosesnya cepat banget! Dalam 3 hari Mochi udah ada di rumah. Dia langsung cocok sama anak-anak gw. Terima kasih Furever!"</p>
            <div class="testi-author"><div class="testi-avatar">👨</div><div><div class="testi-name">Budi Santoso</div><div class="testi-pet">Adopter Mochi · Jakarta</div></div></div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-quote">"Luna kucing pertama gw. Awalnya takut-takut, tapi tim Furever kasih panduan yang sangat membantu. Now I can't imagine life without her!"</p>
            <div class="testi-author"><div class="testi-avatar">👩</div><div><div class="testi-name">Rina Kusuma</div><div class="testi-pet">Adopter Luna · Bandung</div></div></div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-quote">"Kemarin adopsi kelinci disini, Formulirnya simpel, admin responsif. Highly recommended buat yang mau mulai adopsi!"</p>
            <div class="testi-author"><div class="testi-avatar">🧑</div><div><div class="testi-name">Dian Pratiwi</div><div class="testi-pet">Adopter Coco · Surabaya</div></div></div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-quote">"Josjis !!! pokoknya mantep banget dah ni website"</p>
            <div class="testi-author"><div class="testi-avatar">👨</div><div><div class="testi-name">Bagas Perkasa</div><div class="testi-pet">Adopter hachimi · Jakarta</div></div></div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-quote">"Deskripsi sifat hewan di web ini akurat banget. Mumu pintar, aktif, dan cocok banget nemenin saya main dirumah."</p>
            <div class="testi-author"><div class="testi-avatar">👩</div><div><div class="testi-name">Citra Kirana</div><div class="testi-pet">Adopter Mumu · Tangerang</div></div></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <h2>Siap Memberikan Rumah Baru?</h2>
    <p>Bergabung dengan ribuan keluarga yang sudah merasakan kebahagiaan adopsi bersama Furever.</p>
    <a href="{{ route('animals.index') }}" class="btn-primary" style="font-size:1.05rem; padding:16px 38px;">Mulai Adopsi Sekarang !</a>
</section>

<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="/" class="logo" style="color:var(--orange2);">Fur<span style="color:#fff">ever</span> </a>
            <p>Platform adopsi hewan peliharaan terpercaya di Indonesia. Menghubungkan hewan yang butuh cinta dengan keluarga yang siap memberi rumah.</p>
        </div>
        <div>
            <h4>Jelajahi</h4>
            <ul>
                <li><a href="{{ route('animals.index') }}">Semua Hewan</a></li>
                <li><a href="{{ route('animals.index') }}?type=kucing">Kucing</a></li>
                <li><a href="{{ route('animals.index') }}?type=anjing">Anjing</a></li>
                <li><a href="{{ route('animals.index') }}?type=kelinci">Kelinci</a></li>
                <li><a href="{{ route('animals.index') }}?type=burung">burung</a></li>
            </ul>
        </div>
        <div>
            <h4>Akun</h4>
            <ul>
                <li><a href="{{ route('register') }}">Daftar</a></li>
                <li><a href="{{ route('login') }}">Masuk</a></li>
                @auth
                <li><a href="{{ route('adoptions.history') }}">Riwayat Adopsi</a></li>
                @endauth
            </ul>
        </div>
        <div>
            <h4>Info</h4>
            <ul>
                <li><a href="#how-it-works">Cara Adopsi</a></li>
                <li><a href="#">Syarat & Ketentuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
                <li><a href="#">Hubungi Kami</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} Furever. Dibuat dengan cinta untuk hewan-hewan yang mencari rumah.
    </div>
</footer>

<script>
    function filterAnimals(type, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.animal-card').forEach(card => {
            card.style.display = (type === 'all' || card.dataset.type === type) ? 'flex' : 'none';
        });
    }
</script>
</body>
</html>