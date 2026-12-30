<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Adopsi {{ $animal->name }} — Furever</title>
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
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --red:     #C62828; --red-bg:   #FFEBEE;
            --sb-width: 240px;
        }

        body { font-family: 'Nunito', sans-serif; background: var(--cream); color: var(--text); display: flex; min-height: 100vh; }

        /* ── SIDEBAR (sama persis user dashboard) ── */
        .sidebar { width: var(--sb-width); background: var(--white); border-right: 2px solid var(--warm); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto; }
        .sb-logo { padding: 22px 20px 16px; border-bottom: 1.5px solid var(--warm); }
        .sb-logo a { font-family: 'Fredoka One', cursive; font-size: 1.6rem; color: var(--orange); text-decoration: none; display: flex; align-items: center; gap: 0; }
        .sb-logo a span { color: var(--brown); }
        .sb-profile { padding: 18px 20px; border-bottom: 1.5px solid var(--warm); display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; }
        .sb-avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--orange); color: var(--white); display: flex; align-items: center; justify-content: center; font-family: 'Fredoka One', cursive; font-size: 1.5rem; border: 3px solid var(--warm); overflow: hidden; }
        .sb-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .sb-user-name { font-family: 'Fredoka One', cursive; font-size: 1rem; color: var(--brown); }
        .sb-user-email { font-size: 0.72rem; color: var(--muted); font-weight: 600; }
        .sb-nav { flex: 1; padding: 10px 0; }
        .sb-link { display: flex; align-items: center; gap: 10px; padding: 11px 20px; font-size: 0.88rem; font-weight: 700; color: var(--muted); text-decoration: none; transition: all .18s; border-left: 3px solid transparent; }
        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: #FFF3E0; border-left-color: var(--orange); color: var(--orange); }
        .sb-icon { font-size: 1.1rem; width: 22px; text-align: center; flex-shrink: 0; }
        .sb-bottom { padding: 14px 20px; border-top: 1.5px solid var(--warm); }
        .sb-bottom form button { display: flex; align-items: center; gap: 8px; font-family: 'Nunito', sans-serif; font-size: 0.88rem; font-weight: 700; color: var(--muted); background: none; border: none; cursor: pointer; padding: 8px 0; width: 100%; transition: color .18s; }
        .sb-bottom form button:hover { color: var(--orange); }

        /* ── MAIN ── */
        .main { margin-left: var(--sb-width); flex: 1; min-height: 100vh; padding: 36px 48px 60px; }

        /* ── BREADCRUMB ── */
        .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: .82rem; font-weight: 700; color: var(--muted); margin-bottom: 24px; }
        .breadcrumb a { color: var(--orange); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom: 32px; }
        .page-header h1 { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--brown); margin-bottom: 6px; }
        .page-header p { font-size: .95rem; font-weight: 600; color: var(--muted); }
        .page-header p strong { color: var(--brown); }

        /* ── STEP INDICATOR ── */
        .step-track {
            display: flex; align-items: center;
            margin-bottom: 36px;
            max-width: 680px;
        }
        .step-item { display: flex; flex-direction: column; align-items: center; gap: 8px; flex: 1; position: relative; z-index: 1; }
        .step-circle {
            width: 38px; height: 38px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: .9rem;
            transition: all .3s;
        }
        .step-circle.done    { background: var(--green); color: #fff; }
        .step-circle.active  { background: var(--orange); color: #fff; box-shadow: 0 0 0 5px rgba(232,116,42,.18); }
        .step-circle.pending { background: #E8E8E8; color: var(--muted); }
        .step-text { font-size: .72rem; font-weight: 800; color: var(--muted); text-align: center; line-height: 1.3; }
        .step-text.active { color: var(--orange); }
        .step-text.done   { color: var(--green); }
        .step-connector { flex: 1; height: 3px; margin-bottom: 26px; border-radius: 2px; transition: background .4s; }
        .step-connector.done   { background: var(--green); }
        .step-connector.active { background: linear-gradient(to right, var(--green), #E8E8E8); }
        .step-connector.pending{ background: #E8E8E8; }

        /* ── FORM CARD ── */
        .form-card {
            background: var(--white);
            border-radius: 20px;
            border: 1.5px solid var(--warm);
            padding: 32px;
            max-width: 780px;
            margin-bottom: 24px;
        }

        .form-card-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem; color: var(--brown);
            margin-bottom: 6px;
        }
        .form-card-sub {
            font-size: .88rem; font-weight: 600; color: var(--muted);
            margin-bottom: 28px; line-height: 1.6;
        }

        /* Fields */
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px; }
        .field-row.single { grid-template-columns: 1fr; }

        .field-group { display: flex; flex-direction: column; gap: 7px; }
        .field-label { font-size: .84rem; font-weight: 800; color: var(--brown); }
        .field-label .req { color: var(--orange); }

        .field-input, .field-select, .field-textarea {
            padding: 11px 14px;
            border: 2px solid var(--warm);
            border-radius: 12px;
            font-family: 'Nunito', sans-serif;
            font-size: .9rem; font-weight: 600;
            color: var(--text); background: var(--white);
            outline: none; width: 100%;
            transition: border-color .2s, box-shadow .2s;
        }
        .field-input:focus, .field-select:focus, .field-textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(232,116,42,.08);
        }
        .field-input::placeholder, .field-textarea::placeholder { color: var(--muted); font-weight: 600; }
        .field-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%239C7455' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }
        .field-textarea { resize: vertical; min-height: 100px; line-height: 1.65; }

        /* Phone prefix */
        .phone-wrap { display: flex; }
        .phone-prefix { padding: 11px 12px; background: var(--warm); border: 2px solid var(--warm); border-right: none; border-radius: 12px 0 0 12px; font-weight: 800; color: var(--muted); font-size: .9rem; }
        .phone-wrap .field-input { border-radius: 0 12px 12px 0; }

        /* ── CHOICE CARDS (tipe hunian, dll) ── */
        .choice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 4px; }
        .choice-grid.three { grid-template-columns: repeat(3, 1fr); }
        .choice-card {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 16px;
            border: 2px solid var(--warm); border-radius: 14px;
            cursor: pointer; transition: all .18s;
            font-weight: 700; font-size: .88rem; color: var(--brown2);
        }
        .choice-card:hover { border-color: var(--orange2); background: #FFFAF5; }
        .choice-card.selected { border-color: var(--orange); background: #FFF3E0; color: var(--orange); }
        .choice-card input[type="radio"], .choice-card input[type="checkbox"] { display: none; }
        .choice-icon { font-size: 1.4rem; line-height: 1; }
        .choice-desc { font-size: .72rem; color: var(--muted); font-weight: 600; margin-top: 2px; }

        /* ── TOGGLE (ya/tidak) ── */
        .toggle-wrap { display: flex; gap: 10px; margin-top: 4px; }
        .toggle-opt {
            flex: 1; text-align: center; padding: 11px;
            border: 2px solid var(--warm); border-radius: 12px;
            cursor: pointer; font-weight: 800; font-size: .88rem;
            color: var(--brown2); transition: all .18s;
        }
        .toggle-opt:hover { border-color: var(--orange2); }
        .toggle-opt.selected { border-color: var(--orange); background: #FFF3E0; color: var(--orange); }

        /* ── SECTION DIVIDER ── */
        .section-divider {
            font-family: 'Fredoka One', cursive;
            font-size: .95rem; color: var(--brown);
            display: flex; align-items: center; gap: 8px;
            margin: 24px 0 16px;
        }
        .section-divider::after { content: ''; flex: 1; height: 1.5px; background: var(--warm); }

        /* ── REVIEW TABLE (step 4) ── */
        .review-block {
            background: var(--cream);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 16px;
        }
        .review-block-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px;
        }
        .review-block-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem; color: var(--brown);
        }
        .review-edit-btn {
            font-size: .75rem; font-weight: 800; color: var(--orange);
            cursor: pointer; background: none; border: none;
            text-decoration: underline;
        }
        .review-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid var(--warm); font-size: .88rem; }
        .review-row:last-child { border-bottom: none; }
        .review-label { color: var(--muted); font-weight: 700; }
        .review-val { font-weight: 800; color: var(--text); text-align: right; max-width: 55%; }

        /* Agree checkboxes */
        .agree-item {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 16px;
            border: 2px solid var(--warm); border-radius: 14px;
            margin-bottom: 12px; cursor: pointer;
            transition: border-color .18s;
        }
        .agree-item:has(input:checked) { border-color: var(--orange); background: #FFF8F3; }
        .agree-checkbox { width: 20px; height: 20px; accent-color: var(--orange); flex-shrink: 0; margin-top: 2px; cursor: pointer; }
        .agree-title { font-size: .88rem; font-weight: 800; color: var(--brown); margin-bottom: 3px; }
        .agree-desc { font-size: .78rem; font-weight: 600; color: var(--muted); line-height: 1.5; }

        /* ── INFO BOX ── */
        .info-box {
            background: #FFF8F0; border: 1.5px solid var(--orange2);
            border-radius: 12px; padding: 13px 16px;
            font-size: .82rem; font-weight: 600; color: var(--brown2);
            line-height: 1.6; margin-bottom: 22px;
            display: flex; gap: 10px; align-items: flex-start;
        }
        .info-box-icon { font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }

        /* ── BOTTOM ACTIONS ── */
        .form-actions {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 28px;
        }
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 11px 24px; border-radius: 50px;
            border: 2px solid var(--warm); background: transparent;
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .9rem;
            color: var(--brown2); cursor: pointer; text-decoration: none;
            transition: all .18s;
        }
        .btn-back:hover { border-color: var(--orange); color: var(--orange); }
        .btn-next {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 32px; border-radius: 50px;
            border: none; background: var(--orange);
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem;
            color: var(--white); cursor: pointer;
            transition: background .2s, transform .15s;
        }
        .btn-next:hover { background: var(--brown); transform: translateY(-1px); }
        .btn-submit { background: var(--brown); }
        .btn-submit:hover { background: var(--text); }

        /* ── TIPS CARDS ── */
        .tips-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; max-width: 780px; margin-top: 0; }
        .tip-card { background: var(--white); border-radius: 16px; border: 1.5px solid var(--warm); padding: 18px 20px; }
        .tip-icon { font-size: 1.5rem; margin-bottom: 8px; display: block; }
        .tip-title { font-family: 'Fredoka One', cursive; font-size: .95rem; color: var(--orange); margin-bottom: 4px; }
        .tip-text { font-size: .78rem; font-weight: 600; color: var(--muted); line-height: 1.6; }

        /* ── SUCCESS STATE ── */
        .success-wrap {
            max-width: 560px;
            margin: 0 auto;
            text-align: center;
            padding: 40px 20px;
        }
        .success-icon {
            width: 90px; height: 90px;
            border-radius: 50%;
            background: var(--green-bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 20px;
        }
        .review-reason {
    font-size: .82rem;
    max-width: 55%;
    white-space: normal;
    overflow-wrap: anywhere;
    word-break: break-word;
}
        .success-title { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--orange); margin-bottom: 10px; }
        .success-sub { font-size: .95rem; font-weight: 600; color: var(--muted); line-height: 1.7; margin-bottom: 28px; }
        .success-sub strong { color: var(--brown); }

        .next-steps { background: var(--white); border-radius: 18px; border: 1.5px solid var(--warm); padding: 24px; text-align: left; margin-bottom: 24px; }
        .next-steps-title { font-family: 'Fredoka One', cursive; font-size: 1.05rem; color: var(--brown); margin-bottom: 16px; }
        .next-step-item { display: flex; gap: 14px; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid var(--warm); }
        .next-step-item:last-child { border-bottom: none; padding-bottom: 0; }
        .ns-icon { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
        .ns-icon.done { background: var(--orange); }
        .ns-icon.todo { background: #EEE; }
        .ns-title { font-weight: 800; font-size: .9rem; color: var(--brown); margin-bottom: 2px; }
        .ns-desc { font-size: .78rem; font-weight: 600; color: var(--muted); line-height: 1.5; }

        .btn-row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; border-radius: 50px; background: var(--orange); color: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem; text-decoration: none; border: none; cursor: pointer; transition: background .2s; }
        .btn-primary:hover { background: var(--brown); }
        .btn-outline { display: inline-flex; align-items: center; gap: 8px; padding: 12px 26px; border-radius: 50px; background: transparent; color: var(--brown2); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .95rem; text-decoration: none; border: 2px solid var(--warm); cursor: pointer; transition: all .18s; }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }

        .success-quote { font-size: .82rem; font-style: italic; color: var(--muted); font-weight: 600; margin-top: 20px; }

        /* Step visibility */
        .step-panel { display: none; }
        .step-panel.active { display: block; }

        @media (max-width: 900px) {
            .main { padding: 24px 20px; }
            .field-row { grid-template-columns: 1fr; }
            .choice-grid { grid-template-columns: 1fr; }
            .tips-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
    <div class="sb-logo">
        <a href="{{ route('home') }}">🐾 Fur<span>ever</span></a>
    </div>
    <div class="sb-profile">
        <div class="sb-avatar">
            @if(!empty(auth()->user()->avatar))
                <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Avatar">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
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
        <a href="{{ route('animals.index') }}" class="sb-link active">
          Semua Hewan
        </a>
        <a href="{{ route('adoptions.history') }}" class="sb-link">
          Riwayat Adopsi
        </a>
        <a href="#" class="sb-link">
           Pesan
        </a>
        <a href="{{ route('profile.edit') }}" class="sb-link">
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

<!-- ═══ MAIN ═══ -->
<div class="main">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <span>›</span>
        <a href="{{ route('animals.index') }}">Semua Hewan</a>
        <span>›</span>
        <span>Adopsi {{ $animal->name }}</span>
    </div>

    <!-- Header -->
    <div class="page-header">
        <h1>Formulir Pengajuan Adopsi</h1>
        <p>Lengkapi data di bawah ini untuk memulai proses adopsi untuk <strong>{{ $animal->name }}</strong></p>
    </div>

    <!-- Step Indicator -->
    <div class="step-track" id="stepTrack">
        <div class="step-item">
            <div class="step-circle active" id="sc1">1</div>
            <div class="step-text active" id="st1">Informasi<br>Pribadi</div>
        </div>
        <div class="step-connector pending" id="conn1"></div>
        <div class="step-item">
            <div class="step-circle pending" id="sc2">2</div>
            <div class="step-text" id="st2">Lingkungan<br>Rumah</div>
        </div>
        <div class="step-connector pending" id="conn2"></div>
        <div class="step-item">
            <div class="step-circle pending" id="sc3">3</div>
            <div class="step-text" id="st3">Pengalaman<br>& Alasan</div>
        </div>
        <div class="step-connector pending" id="conn3"></div>
        <div class="step-item">
            <div class="step-circle pending" id="sc4">4</div>
            <div class="step-text" id="st4">Konfirmasi</div>
        </div>
    </div>

    <form action="{{ route('adoptions.store', $animal->id) }}" method="POST" id="adoptForm">
        @csrf

        <!-- ════ STEP 1: INFORMASI PRIBADI ════ -->
        <div class="step-panel active" id="panel1">
            <div class="form-card">
                <div class="form-card-title">Informasi Pribadi</div>
                <div class="form-card-sub">Pastikan data yang Anda masukkan adalah data terbaru dan valid untuk mempermudah tim verifikasi kami.</div>

                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Nama Lengkap Sesuai KTP <span class="req">*</span></label>
                        <input type="text" name="applicant_name" class="field-input" required
                            placeholder="Contoh: Budi Santoso"
                            value="{{ old('applicant_name', auth()->user()->name) }}">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Alamat Email</label>
                        <input type="email" name="applicant_email" class="field-input"
                            placeholder="nama@email.com"
                            value="{{ old('applicant_email', auth()->user()->email) }}" readonly
                            style="background:#FAFAFA;color:var(--muted);">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Nomor WhatsApp <span class="req">*</span></label>
                        <div class="phone-wrap">
                            <span class="phone-prefix">+62</span>
                            <input type="tel" name="applicant_phone" class="field-input" required
                                placeholder="812-3456-7890"
                                value="{{ old('applicant_phone', auth()->user()->phone ?? '') }}">
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Pekerjaan Saat Ini</label>
                        <input type="text" name="applicant_job" class="field-input"
                            placeholder="Contoh: Digital Designer"
                            value="{{ old('applicant_job') }}">
                    </div>
                </div>

                <div class="field-row single">
                    <div class="field-group">
                        <label class="field-label">Alamat Lengkap <span class="req">*</span></label>
                        <input type="text" name="applicant_address" class="field-input" required
                            placeholder="Jl. Nama Jalan No. XX, Kelurahan, Kecamatan, Kota"
                            value="{{ old('applicant_address', auth()->user()->address ?? '') }}">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('animals.index') }}" class="btn-back">Batalkan</a>
                    <button type="button" class="btn-next" onclick="goStep(2)">Selanjutnya </button>
                </div>
            </div>

            <div class="tips-row">
                <div class="tip-card">
                    <span class="tip-icon">💡</span>
                    <div class="tip-title">Tips Pengisian</div>
                    <p class="tip-text">Sertakan informasi selengkap mungkin. Tim kami memprioritaskan calon adopter yang memberikan gambaran jelas mengenai kesiapan mereka.</p>
                </div>
                <div class="tip-card">
                    <span class="tip-icon">🛡️</span>
                    <div class="tip-title">Data Aman</div>
                    <p class="tip-text">Data Anda dijamin aman dan hanya digunakan untuk proses seleksi adopsi hewan.</p>
                </div>
            </div>
        </div>

        <!-- ════ STEP 2: LINGKUNGAN RUMAH ════ -->
        <div class="step-panel" id="panel2">
            <div class="form-card">
                <div class="form-card-title">Lingkungan Rumah</div>
                <div class="form-card-sub">Bantu kami memastikan bahwa rumah Anda adalah tempat yang aman dan nyaman bagi calon anggota keluarga baru.</div>

                <div class="section-divider">Tipe Kediaman</div>
                <div class="choice-grid" id="homeTypeGrid">
                    <label class="choice-card" onclick="selectChoice(this, 'home_type', 'rumah')">
                        <input type="radio" name="home_type" value="rumah" required>
                        <span class="choice-icon">🏠</span>
                        <div>
                            <div>Rumah Tapak</div>
                            <div class="choice-desc">Memiliki area luar ruangan atau taman.</div>
                        </div>
                    </label>
                    <label class="choice-card" onclick="selectChoice(this, 'home_type', 'apartemen')">
                        <input type="radio" name="home_type" value="apartemen">
                        <span class="choice-icon">🏢</span>
                        <div>
                            <div>Apartemen / Kondominium</div>
                            <div class="choice-desc">Lantai bertingkat dengan akses terbatas.</div>
                        </div>
                    </label>
                    <label class="choice-card" onclick="selectChoice(this, 'home_type', 'kost')">
                        <input type="radio" name="home_type" value="kost">
                        <span class="choice-icon">🏘</span>
                        <div>
                            <div>Kost / Kontrakan</div>
                            <div class="choice-desc">Tempat tinggal sewa per kamar/unit.</div>
                        </div>
                    </label>
                    <label class="choice-card" onclick="selectChoice(this, 'home_type', 'lainnya')">
                        <input type="radio" name="home_type" value="lainnya">
                        <span class="choice-icon">📍</span>
                        <div>
                            <div>Lainnya</div>
                            <div class="choice-desc">Tipe hunian lainnya.</div>
                        </div>
                    </label>
                </div>

                <div class="section-divider">Keamanan & Area Luar</div>
                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Ada Halaman / Taman?</label>
                        <div class="toggle-wrap">
                            <div class="toggle-opt" onclick="selectToggle('has_yard', '1', this)">✅ Ya, ada</div>
                            <div class="toggle-opt" onclick="selectToggle('has_yard', '0', this)">❌ Tidak ada</div>
                        </div>
                        <input type="hidden" name="has_yard" id="has_yard" value="">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Ada Pagar Pengaman?</label>
                        <div class="toggle-wrap">
                            <div class="toggle-opt" onclick="selectToggle('has_fence', '1', this)">✅ Ya, berpagar</div>
                            <div class="toggle-opt" onclick="selectToggle('has_fence', '0', this)">❌ Tidak</div>
                        </div>
                        <input type="hidden" name="has_fence" id="has_fence" value="">
                    </div>
                </div>

                <div class="section-divider">Penghuni Rumah</div>
                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Jumlah Orang Dewasa</label>
                        <input type="number" name="adults_count" class="field-input" min="1" max="20"
                            placeholder="Misal: 2" value="{{ old('adults_count') }}">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Jumlah Anak-anak (&lt; 12 thn)</label>
                        <input type="number" name="children_count" class="field-input" min="0" max="20"
                            placeholder="Misal: 1" value="{{ old('children_count', 0) }}">
                    </div>
                </div>

                <div class="field-group" style="margin-bottom:0">
                    <label class="field-label">Hewan Peliharaan Lain Saat Ini</label>
                    <textarea name="other_pets_desc" class="field-textarea" rows="2"
                        placeholder="Sebutkan jenis, umur, dan temperamen (Contoh: 1 Anjing Golden Retriever, 3 thn, ramah)">{{ old('other_pets_desc') }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-back" onclick="goStep(1)">Kembali</button>
                    <button type="button" class="btn-next" onclick="goStep(3)">Selanjutnya </button>
                </div>
            </div>

            <div class="tips-row">
                <div class="tip-card">
                    <span class="tip-icon">🛡️</span>
                    <div class="tip-title">Privasi Terjamin</div>
                    <p class="tip-text">Data lingkungan Anda hanya digunakan untuk evaluasi kecocokan pet.</p>
                </div>
                <div class="tip-card">
                    <span class="tip-icon">❓</span>
                    <div class="tip-title">Butuh Bantuan?</div>
                    <p class="tip-text">Hubungi tim konsultan kami jika Anda memiliki keraguan tentang tipe rumah.</p>
                </div>
                <div class="tip-card" style="grid-column:1/-1">
                    <span class="tip-icon">⏱️</span>
                    <div class="tip-title">Estimasi Review</div>
                    <p class="tip-text">Proses review formulir biasanya memakan waktu 2–3 hari kerja.</p>
                </div>
            </div>
        </div>

        <!-- ════ STEP 3: PENGALAMAN & ALASAN ════ -->
        <div class="step-panel" id="panel3">
            <div class="form-card">
                <div class="form-card-title">Pengalaman & Alasan</div>
                <div class="form-card-sub">Bantu kami memahami pengalaman dan gaya hidup Anda untuk memastikan kecocokan terbaik.</div>

                <div class="field-group" style="margin-bottom:20px;">
                    <label class="field-label">Pernah memelihara hewan sebelumnya? <span class="req">*</span></label>
                    <div class="choice-grid" id="expGrid">
                        <label class="choice-card" onclick="selectChoice(this, 'has_experience', 'ya')">
                            <input type="radio" name="has_experience" value="ya" required>
                            <span class="choice-icon"></span>
                            <div>Ya, Pernah</div>
                        </label>
                        <label class="choice-card" onclick="selectChoice(this, 'has_experience', 'tidak')">
                            <input type="radio" name="has_experience" value="tidak">
                            <span class="choice-icon"></span>
                            <div>Belum Pernah</div>
                        </label>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Waktu untuk hewan setiap hari?</label>
                        <select name="daily_time" class="field-select">
                            <option value="">Pilih durasi...</option>
                            <option value="<2jam">Kurang dari 2 jam</option>
                            <option value="2-4jam">2–4 jam</option>
                            <option value="4-6jam">4–6 jam</option>
                            <option value=">6jam">Lebih dari 6 jam</option>
                            <option value="fulltime">Hampir seharian (WFH/di rumah)</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Siapa yang jaga hewan saat bepergian?</label>
                        <div class="choice-grid three" id="caretakerGrid" style="margin-top:4px;">
                            <label class="choice-card" style="flex-direction:column;text-align:center;padding:10px;" onclick="selectChoice(this, 'caretaker', 'keluarga')">
                                <input type="radio" name="caretaker" value="keluarga">
                                <span class="choice-icon">👨‍👩‍👧</span>
                                <div style="font-size:.8rem;">Keluarga</div>
                            </label>
                            <label class="choice-card" style="flex-direction:column;text-align:center;padding:10px;" onclick="selectChoice(this, 'caretaker', 'pet_hotel')">
                                <input type="radio" name="caretaker" value="pet_hotel">
                                <span class="choice-icon">🏨</span>
                                <div style="font-size:.8rem;">Pet Hotel</div>
                            </label>
                            <label class="choice-card" style="flex-direction:column;text-align:center;padding:10px;" onclick="selectChoice(this, 'caretaker', 'teman')">
                                <input type="radio" name="caretaker" value="teman">
                                <span class="choice-icon">👥</span>
                                <div style="font-size:.8rem;">Teman</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="field-group" style="margin-bottom:18px;margin-top:4px;">
                    <label class="field-label">Mengapa Anda ingin mengadopsi {{ $animal->name }}? <span class="req">*</span></label>
                    <textarea name="message" class="field-textarea" rows="4" required minlength="30"
                        placeholder="Ceritakan motivasi Anda — misal: ingin teman baru, menyelamatkan hewan terlantar, cocok dengan karakter {{ $animal->name }}...">{{ old('message') }}</textarea>
                </div>

                <div class="info-box">
                    <span class="info-box-icon">💡</span>
                    <span>Kejujuran Anda membantu kami menemukan kecocokan yang tepat. Kami mencari komitmen jangka panjang, bukan kesempurnaan.</span>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-back" onclick="goStep(2)">Kembali</button>
                    <button type="button" class="btn-next" onclick="goStep(4)">Selanjutnya</button>
                </div>
            </div>
        </div>

        <!-- ════ STEP 4: KONFIRMASI ════ -->
        <div class="step-panel" id="panel4">
            <div class="form-card">
                <div class="form-card-title">Konfirmasi Pengajuan</div>
                <div class="form-card-sub">Hampir selesai! Mohon periksa kembali data Anda sebelum mengirim pengajuan.</div>

                <!-- Review: Data Diri -->
                <div class="review-block">
                    <div class="review-block-header">
                        <div class="review-block-title">Data Profil</div>
                        <button type="button" class="review-edit-btn" onclick="goStep(1)">Ubah</button>
                    </div>
                    <div class="review-row"><span class="review-label">Nama Lengkap</span><span class="review-val" id="rev_name">—</span></div>
                    <div class="review-row"><span class="review-label">Email</span><span class="review-val">{{ auth()->user()->email }}</span></div>
                    <div class="review-row"><span class="review-label">No. WhatsApp</span><span class="review-val" id="rev_phone">—</span></div>
                    <div class="review-row"><span class="review-label">Pekerjaan</span><span class="review-val" id="rev_job">—</span></div>
                    <div class="review-row"><span class="review-label">Alamat</span><span class="review-val" id="rev_address">—</span></div>
                </div>

                <!-- Review: Hunian -->
                <div class="review-block">
                    <div class="review-block-header">
                        <div class="review-block-title">Hunian & Lingkungan</div>
                        <button type="button" class="review-edit-btn" onclick="goStep(2)">Ubah</button>
                    </div>
                    <div class="review-row"><span class="review-label">Tipe Rumah</span><span class="review-val" id="rev_home">—</span></div>
                    <div class="review-row"><span class="review-label">Halaman Luar</span><span class="review-val" id="rev_yard">—</span></div>
                    <div class="review-row"><span class="review-label">Penghuni</span><span class="review-val" id="rev_residents">—</span></div>
                </div>

                <!-- Review: Pengalaman -->
                <div class="review-block">
                    <div class="review-block-header">
                        <div class="review-block-title">Pengalaman Peliharaan</div>
                        <button type="button" class="review-edit-btn" onclick="goStep(3)">Ubah</button>
                    </div>
                    <div class="review-row"><span class="review-label">Pernah pelihara hewan?</span><span class="review-val" id="rev_exp">—</span></div>
                    <div class="review-row"><span class="review-label">Waktu per hari</span><span class="review-val" id="rev_time">—</span></div>
                    <div class="review-row"><span class="review-label">Alasan adopsi</span><span class="review-val review-reason" id="rev_reason">—</span></div>
                </div>

                <!-- Persetujuan -->
                <label class="agree-item">
                    <input type="checkbox" name="agree1" class="agree-checkbox" required>
                    <div>
                        <div class="agree-title">Saya menyetujui Syarat & Ketentuan Adopsi Furever</div>
                        <div class="agree-desc">Termasuk komitmen untuk memberikan perawatan medis rutin dan lingkungan hidup yang layak bagi hewan yang diadopsi.</div>
                    </div>
                </label>
                <label class="agree-item">
                    <input type="checkbox" name="agree2" class="agree-checkbox" required>
                    <div>
                        <div class="agree-title">Saya menyatakan bahwa semua informasi yang diberikan adalah benar</div>
                        <div class="agree-desc">Pemalsuan data dapat mengakibatkan pembatalan otomatis proses adopsi.</div>
                    </div>
                </label>

                <div class="form-actions">
                    <button type="button" class="btn-back" onclick="goStep(3)">Kembali</button>
                    <button type="submit" class="btn-next btn-submit">Kirim Pengajuan</button>
                </div>
            </div>
        </div>

    </form>

</div>

<script>
    let currentStep = 1;
    const totalSteps = 4;

    function goStep(target) {
        // 🚨 CEK VALIDASI: Jangan biarin user maju kalau ada form yg kosong
        if (target > currentStep) {
            const currentPanel = document.getElementById('panel' + currentStep);
            const requiredInputs = currentPanel.querySelectorAll('input[required], textarea[required], select[required]');
            
            for (let input of requiredInputs) {
                if (!input.checkValidity()) {
                    input.reportValidity(); // Ini yg bakal nampilin popup merah bawaan browser
                    return; // Stop! Gagal pindah step
                }
            }
        }

        // Hide all panels
        document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel' + target).classList.add('active');

        // Update step indicators
        for (let i = 1; i <= totalSteps; i++) {
            const sc = document.getElementById('sc' + i);
            const st = document.getElementById('st' + i);
            sc.className = 'step-circle';
            st.className = 'step-text';

            if (i < target) {
                sc.classList.add('done');
                sc.innerHTML = '✓';
                st.classList.add('done');
            } else if (i === target) {
                sc.classList.add('active');
                st.classList.add('active');
            } else {
                sc.classList.add('pending');
                sc.innerHTML = i; // Balikin angka kalau mundur
            }
        }

        // Update connectors
        for (let i = 1; i <= totalSteps - 1; i++) {
            const conn = document.getElementById('conn' + i);
            if (!conn) continue;
            conn.className = 'step-connector';
            if (i < target) conn.classList.add('done');
            else if (i === target) conn.classList.add('active');
            else conn.classList.add('pending');
        }

        currentStep = target;

        // Populate review if going to step 4
        if (target === 4) populateReview();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function selectChoice(label, name, val) {
        // Deselect all in same group
        const group = label.closest('.choice-grid');
        group.querySelectorAll('.choice-card').forEach(c => c.classList.remove('selected'));
        label.classList.add('selected');
        label.querySelector('input').checked = true;
    }

    function selectToggle(name, val, btn) {
        const wrap = btn.parentElement;
        wrap.querySelectorAll('.toggle-opt').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        document.getElementById(name).value = val;
    }

    function getVal(name) {
        const el = document.querySelector(`[name="${name}"]`);
        if (!el) return '—';
        return el.value || '—';
    }

    function getRadio(name) {
        const el = document.querySelector(`input[name="${name}"]:checked`);
        return el ? el.value : '—';
    }

    function populateReview() {
        document.getElementById('rev_name').textContent    = getVal('applicant_name') || '—';
        document.getElementById('rev_phone').textContent   = '+62 ' + (getVal('applicant_phone') || '—');
        document.getElementById('rev_job').textContent     = getVal('applicant_job') || '—';
        document.getElementById('rev_address').textContent = getVal('applicant_address') || '—';

        const homeMap = { rumah: 'Rumah Tapak', apartemen: 'Apartemen', kost: 'Kost/Kontrakan', lainnya: 'Lainnya' };
        document.getElementById('rev_home').textContent = homeMap[getRadio('home_type')] || '—';

        const yard  = document.getElementById('has_yard').value;
        const fence = document.getElementById('has_fence').value;
        document.getElementById('rev_yard').textContent = (yard === '1' ? 'Ada' : yard === '0' ? 'Tidak ada' : '—') + (fence === '1' ? ', Berpagar' : '');

        const adults   = getVal('adults_count');
        const children = getVal('children_count');
        document.getElementById('rev_residents').textContent = `${adults} Dewasa, ${children} Anak-anak`;

        document.getElementById('rev_exp').textContent  = getRadio('has_experience') === 'ya' ? 'Ya, Pernah' : getRadio('has_experience') === 'tidak' ? 'Belum Pernah' : '—';
        document.getElementById('rev_time').textContent = getVal('daily_time') || '—';

        const msg = getVal('message');
        document.getElementById('rev_reason').textContent = msg.length > 120 ? msg.substring(0, 120) + '...' : msg;
    }
</script>

</body>
</html>