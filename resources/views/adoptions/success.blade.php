<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil — Furever</title>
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
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --sb-width: 240px;
        }

        body { font-family: 'Nunito', sans-serif; background: var(--cream); color: var(--text); display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 22px 20px 16px; border-bottom: 1.5px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.6rem; color: var(--orange); text-decoration: none; }
        .sb-logo a span { color: var(--brown); }
        .sb-profile { padding: 18px 20px; border-bottom: 1.5px solid var(--warm); display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; }
        .sb-avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--orange); color: var(--white); display: flex; align-items: center; justify-content: center; font-family: 'Fredoka One', cursive; font-size: 1.5rem; border: 3px solid var(--warm); }
        .sb-user-name  { font-family: 'Fredoka One', cursive; font-size: 1rem; color: var(--brown); }
        .sb-user-email { font-size: 0.72rem; color: var(--muted); font-weight: 600; }
        .sb-nav { flex: 1; padding: 10px 0; }
        .sb-link { display: flex; align-items: center; gap: 10px; padding: 11px 20px; font-size: 0.88rem; font-weight: 700; color: var(--muted); text-decoration: none; transition: all .18s; border-left: 3px solid transparent; }
        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: #FFF3E0; border-left-color: var(--orange); color: var(--orange); }
        .sb-bottom { padding: 14px 20px; border-top: 1.5px solid var(--warm); }
        .sb-bottom form button { display: flex; align-items: center; gap: 8px; font-family: 'Nunito', sans-serif; font-size: 0.88rem; font-weight: 700; color: var(--muted); background: none; border: none; cursor: pointer; padding: 8px 0; width: 100%; }
        .sb-bottom form button:hover { color: var(--orange); }

        /* ── MAIN ── */
        .main { margin-left: var(--sb-width); flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }

        /* ── SUCCESS CARD ── */
        .success-card {
            background: var(--white);
            border-radius: 24px;
            border: 1.5px solid var(--warm);
            padding: 48px 40px 40px;
            max-width: 560px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 40px rgba(123,63,26,.08);
        }

        /* Icon */
        .success-icon-wrap {
            position: relative;
            width: 100px; height: 100px;
            margin: 0 auto 28px;
        }
        .success-icon-bg {
            width: 100px; height: 100px;
            border-radius: 50%;
            background: var(--green-bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.8rem;
            animation: popIn .5s cubic-bezier(.175,.885,.32,1.275) both;
        }
        .success-paw {
            position: absolute;
            bottom: -4px; right: -4px;
            width: 38px; height: 38px;
            background: var(--orange);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            border: 3px solid var(--white);
            animation: popIn .5s .2s cubic-bezier(.175,.885,.32,1.275) both;
        }
        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .success-title {
            font-family: 'Fredoka One', cursive;
            font-size: 2rem; color: var(--orange);
            margin-bottom: 12px;
        }
        .success-sub {
            font-size: .95rem; font-weight: 600;
            color: var(--muted); line-height: 1.75;
            margin-bottom: 32px;
        }
        .success-sub strong { color: var(--brown); }

        /* Next steps */
        .next-steps {
            background: var(--cream);
            border-radius: 16px;
            padding: 22px 24px;
            text-align: left;
            margin-bottom: 28px;
        }
        .next-steps-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem; color: var(--brown);
            margin-bottom: 16px;
        }
        .step-item {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 10px 0;
            border-bottom: 1px solid var(--warm);
        }
        .step-item:last-child { border-bottom: none; padding-bottom: 0; }
        .step-dot {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .step-dot.done { background: var(--orange); }
        .step-dot.todo { background: #E8E8E8; }
        .step-label { font-weight: 800; font-size: .88rem; color: var(--brown); margin-bottom: 2px; }
        .step-label.active { color: var(--orange); }
        .step-desc { font-size: .78rem; font-weight: 600; color: var(--muted); line-height: 1.5; }

        /* Buttons */
        .btn-row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; border-radius: 50px;
            background: var(--orange); color: var(--white);
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: background .2s;
        }
        .btn-primary:hover { background: var(--brown); }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 26px; border-radius: 50px;
            background: transparent; color: var(--brown2);
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem;
            text-decoration: none; border: 2px solid var(--warm); cursor: pointer;
            transition: all .18s;
        }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }

        .success-quote {
            font-size: .8rem; font-style: italic;
            color: var(--muted); font-weight: 600;
            margin-top: 24px; line-height: 1.6;
        }

        @media (max-width: 700px) { .success-card { padding: 32px 20px; } .btn-row { flex-direction: column; } }
    </style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<aside class="sidebar">
    <div class="sb-logo">
        <a href="{{ route('home') }}">🐾 Fur<span>ever</span></a>
    </div>
    <div class="sb-profile">
        <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div>
            <div class="sb-user-name">{{ auth()->user()->name }}</div>
            <div class="sb-user-email">{{ auth()->user()->email }}</div>
        </div>
    </div>
    <nav class="sb-nav">
        <a href="{{ route('user.dashboard') }}" class="sb-link">Dashboard</a>
        <a href="{{ route('animals.index') }}" class="sb-link active">Semua Hewan</a>
        <a href="{{ route('adoptions.history') }}" class="sb-link">Riwayat Adopsi</a>
        <a href="#" class="sb-link">Pesan</a>
        <a href="{{ route('user.settings') }}" class="sb-link">Pengaturan</a>
    </nav>
    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Keluar</button>
        </form>
    </div>
</aside>

<!-- ── MAIN ── -->
<div class="main">
    <div class="success-card">

        <!-- Icon -->
        <div class="success-icon-wrap">
            <div class="success-icon-bg">✅</div>
            <div class="success-paw">🐾</div>
        </div>

        <div class="success-title">Formulir Berhasil Dikirim!</div>
        <div class="success-sub">
            Terima kasih telah melengkapi pengajuan adopsi untuk <strong>{{ $animal->name }}</strong>.<br>
            Tim kami akan meninjau data Anda dalam <strong>2–3 hari kerja</strong>.
        </div>

        <!-- Langkah selanjutnya -->
        <div class="next-steps">
            <div class="next-steps-title">Langkah Selanjutnya:</div>

            <div class="step-item">
                <div class="step-dot done">📋</div>
                <div>
                    <div class="step-label active">Formulir Terkirim</div>
                    <div class="step-desc">Data Anda sedang masuk dalam antrean verifikasi.</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-dot todo">🔍</div>
                <div>
                    <div class="step-label">Review Admin</div>
                    <div class="step-desc">Tim Furever akan mempelajari pengajuan Anda dalam 2–3 hari kerja.</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-dot todo">📦</div>
                <div>
                    <div class="step-label">Tahap Pengiriman</div>
                    <div class="step-desc">
                        Setelah disetujui, kami akan memproses pengiriman
                        <strong>{{ $animal->name }}</strong> ke rumah baru Anda.
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="btn-row">
            <a href="{{ route('user.dashboard') }}" class="btn-primary">Kembali ke Dashboard</a>
            <a href="{{ route('adoptions.history') }}" class="btn-outline">Lihat Status Pengajuan</a>
        </div>

        <div class="success-quote">
            "Satu keputusan Anda, satu kebahagiaan untuk selamanya."
        </div>

    </div>
</div>

</body>
</html>