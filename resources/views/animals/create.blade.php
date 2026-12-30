<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Hewan — Furever Admin</title>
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
            --error:   #D32F2F;
            --error-bg:#FFEBEE;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #F8F9FA;
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ═══ SIDEBAR (sama persis dashboard) ═══ */
        .sidebar {
            width: var(--sb-width);
            background: var(--white);
            border-right: 2px solid var(--warm);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            overflow-y: auto;
        }

        .sb-logo {
            padding: 24px 20px 20px;
            border-bottom: 2px solid var(--warm);
        }

        .sb-logo a {
            font-family: 'Fredoka One', cursive;
            font-size: 1.7rem;
            color: var(--orange);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sb-logo a span { color: var(--brown); }
        .sb-logo-sub { font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }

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

        .sb-admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .sb-admin-name { font-size: 0.85rem; font-weight: 800; color: var(--brown); line-height: 1.2; }
        .sb-admin-role { font-size: 0.7rem; color: var(--orange); font-weight: 700; }

        .sb-nav { flex: 1; padding: 8px 0; }
        .sb-group-label { font-size: 0.62rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--muted); padding: 18px 20px 6px; }

        .sb-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px;
            font-size: 0.88rem; font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            transition: all .18s;
            border-left: 3px solid transparent;
        }

        .sb-link:hover { background: var(--warm); color: var(--orange); }
        .sb-link.active { background: #FFF3E0; border-left-color: var(--orange); color: var(--orange); }
        .sb-icon { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }

        .sb-badge { margin-left: auto; background: var(--orange); color: var(--white); font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 50px; }
        .sb-badge.muted { background: var(--warm); color: var(--muted); }

        .sb-bottom { padding: 16px 20px; border-top: 2px solid var(--warm); }
        .sb-bottom form button {
            display: flex; align-items: center; gap: 8px;
            font-family: 'Nunito', sans-serif; font-size: 0.85rem; font-weight: 700;
            color: var(--muted); background: none; border: none; cursor: pointer;
            padding: 8px 0; width: 100%; transition: color .18s;
        }
        .sb-bottom form button:hover { color: var(--orange); }

        /* ═══ MAIN ═══ */
        .main { margin-left: var(--sb-width); flex: 1; display: flex; flex-direction: column; }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 40;
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; }

        .topbar-back {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.82rem; font-weight: 800;
            color: var(--muted); text-decoration: none;
            padding: 6px 12px; border-radius: 8px;
            border: 1.5px solid var(--border);
            transition: all .18s;
        }
        .topbar-back:hover { border-color: var(--orange); color: var(--orange); }

        .topbar-title { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }

        .content { padding: 32px; flex: 1; }

        /* ═══ FORM LAYOUT ═══ */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        /* ═══ PANELS ═══ */
        .panel {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .panel:last-child { margin-bottom: 0; }

        .panel-header {
            padding: 18px 24px 16px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.05rem;
            color: var(--text);
            display: flex; align-items: center; gap: 8px;
        }

        .panel-body { padding: 24px; }

        /* ═══ FORM FIELDS ═══ */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row.three { grid-template-columns: 1fr 1fr 1fr; }
        .form-row.full  { grid-template-columns: 1fr; }

        .form-group { margin-bottom: 20px; }
        .form-group:last-child { margin-bottom: 0; }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--brown);
            margin-bottom: 8px;
        }

        .form-label .required { color: var(--orange); margin-left: 2px; }
        .form-label .hint { font-weight: 600; color: var(--muted); font-size: 0.78rem; margin-left: 6px; }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid var(--warm);
            border-radius: 12px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(232,116,42,.08);
        }

        .form-input::placeholder, .form-textarea::placeholder { color: var(--muted); font-weight: 600; }
        .form-input.error, .form-select.error, .form-textarea.error { border-color: var(--error); }

        .form-textarea { resize: vertical; min-height: 100px; line-height: 1.6; }

        .field-error { font-size: 0.78rem; font-weight: 700; color: var(--error); margin-top: 5px; }

        /* Select with arrow */
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%239C7455' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }

        /* Tags input */
        .tags-wrap {
            border: 2px solid var(--warm);
            border-radius: 12px;
            padding: 8px 10px;
            display: flex; flex-wrap: wrap; gap: 6px;
            cursor: text;
            transition: border-color .2s, box-shadow .2s;
            min-height: 46px;
            align-items: center;
        }

        .tags-wrap:focus-within {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(232,116,42,.08);
        }

        .tag-item {
            display: inline-flex; align-items: center; gap: 5px;
            background: #FFF3E0;
            border: 1.5px solid var(--orange2);
            color: var(--orange);
            font-size: 0.78rem; font-weight: 800;
            padding: 3px 10px;
            border-radius: 50px;
        }

        .tag-item button {
            background: none; border: none; cursor: pointer;
            color: var(--orange); font-size: 0.75rem; line-height: 1;
            padding: 0; font-weight: 900;
        }

        .tags-input {
            border: none; outline: none;
            font-family: 'Nunito', sans-serif;
            font-size: 0.88rem; font-weight: 600;
            color: var(--text);
            background: transparent;
            min-width: 120px; flex: 1;
        }

        .tags-input::placeholder { color: var(--muted); }

        .tags-hint { font-size: 0.75rem; font-weight: 600; color: var(--muted); margin-top: 5px; }

        /* ═══ IMAGE UPLOAD ═══ */
        .upload-zone {
            border: 2.5px dashed var(--orange2);
            border-radius: 16px;
            background: #FFFAF5;
            padding: 32px 20px;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            position: relative;
        }

        .upload-zone:hover, .upload-zone.dragover {
            border-color: var(--orange);
            background: #FFF3E0;
        }

        .upload-zone input[type="file"] {
            position: absolute; inset: 0;
            opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }

        .upload-icon { font-size: 2.8rem; margin-bottom: 10px; }

        .upload-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem; color: var(--brown);
            margin-bottom: 4px;
        }

        .upload-sub { font-size: 0.78rem; font-weight: 600; color: var(--muted); }
        .upload-limit { font-size: 0.72rem; font-weight: 700; color: var(--muted); margin-top: 8px; }

        /* Preview */
        .preview-wrap {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            margin-top: 14px;
            display: none;
        }

        .preview-wrap.show { display: block; }

        .preview-wrap img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            border-radius: 14px;
        }

        .preview-remove {
            position: absolute;
            top: 8px; right: 8px;
            background: rgba(0,0,0,.55);
            color: white;
            border: none;
            border-radius: 50%;
            width: 28px; height: 28px;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex; align-items: center; justify-content: center;
            transition: background .18s;
        }

        .preview-remove:hover { background: var(--error); }

        /* ═══ STATUS RADIO ═══ */
        .radio-group { display: flex; flex-direction: column; gap: 8px; }

        .radio-label {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px;
            border: 2px solid var(--warm);
            border-radius: 12px;
            cursor: pointer;
            transition: all .18s;
            font-weight: 700; font-size: 0.88rem;
            color: var(--brown2);
        }

        .radio-label:hover { border-color: var(--orange2); background: #FFFAF5; }

        .radio-label input[type="radio"] { display: none; }

        .radio-label.checked {
            border-color: var(--orange);
            background: #FFF3E0;
            color: var(--orange);
        }

        .radio-dot {
            width: 16px; height: 16px;
            border-radius: 50%;
            border: 2px solid var(--warm);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: all .18s;
        }

        .radio-label.checked .radio-dot {
            border-color: var(--orange);
            background: var(--orange);
        }

        .radio-label.checked .radio-dot::after {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: white;
        }

        /* ═══ SUBMIT BUTTONS ═══ */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background .2s, transform .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-bottom: 10px;
        }

        .btn-submit:hover { background: var(--brown); transform: translateY(-1px); }

        .btn-cancel {
            width: 100%;
            padding: 11px;
            background: transparent;
            color: var(--muted);
            border: 2px solid var(--warm);
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.88rem;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: all .18s;
        }

        .btn-cancel:hover { border-color: var(--orange); color: var(--orange); }

        /* ═══ VALIDATION ERRORS ═══ */
        .error-banner {
            background: var(--error-bg);
            border: 1.5px solid #FFCDD2;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 0.85rem; font-weight: 700; color: var(--error);
        }

        .error-banner ul { list-style: none; display: flex; flex-direction: column; gap: 4px; }
        .error-banner ul li::before { content: '✕ '; }

        /* ═══ CHAR COUNTER ═══ */
        .char-counter {
            font-size: 0.72rem; font-weight: 700;
            color: var(--muted);
            text-align: right;
            margin-top: 4px;
        }

        /* ═══ RESPONSIVE ═══ */
        @media (max-width: 1100px) { .form-grid { grid-template-columns: 1fr; } }
        @media (max-width: 900px)  { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<!-- SIDEBAR -->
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
        <div class="sb-group-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link">
            <span class="sb-icon">🏠</span> Dashboard
        </a>

        <div class="sb-group-label">Kelola Data</div>
        <a href="{{ route('admin.animals.index') }}" class="sb-link active">
            <span class="sb-icon">🐾</span> Hewan
            <span class="sb-badge muted">{{ \App\Models\Animal::count() }}</span>
        </a>
        <a href="#" class="sb-link">
            <span class="sb-icon">📋</span> Pengajuan Adopsi
        </a>
        <a href="{{ route('admin.users.index') }}" class="sb-link">
            <span class="sb-icon">👥</span> Pengguna
        </a>

        <div class="sb-group-label">Konten</div>
        <a href="#" class="sb-link"><span class="sb-icon">📝</span> Blog & Tips <span class="sb-badge muted">Soon</span></a>
        <a href="#" class="sb-link"><span class="sb-icon">🌟</span> Testimoni <span class="sb-badge muted">Soon</span></a>

        <div class="sb-group-label">Keuangan</div>
        <a href="#" class="sb-link"><span class="sb-icon">💰</span> Donasi Masuk <span class="sb-badge muted">Soon</span></a>
        <a href="#" class="sb-link"><span class="sb-icon">📊</span> Laporan <span class="sb-badge muted">Soon</span></a>

        <div class="sb-group-label">Sistem</div>
        <a href="{{ route('profile.edit') }}" class="sb-link"><span class="sb-icon">⚙️</span> Pengaturan</a>
        <a href="{{ route('home') }}" class="sb-link"><span class="sb-icon">🌐</span> Lihat Website</a>
    </nav>

    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><span>🚪</span> Keluar</button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="main">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <a href="{{ route('admin.animals.index') }}" class="topbar-back">← Kembali</a>
            <div class="topbar-title">Tambah Hewan Baru 🐾</div>
        </div>
    </header>

    <div class="content">

        {{-- Validation errors --}}
        @if($errors->any())
            <div class="error-banner">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.animals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                <!-- ═══ KOLOM KIRI ═══ -->
                <div>

                    <!-- Identitas -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">📋 Identitas Hewan</div>
                        </div>
                        <div class="panel-body">

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="name">
                                        Nama Hewan <span class="required">*</span>
                                    </label>
                                    <input type="text" id="name" name="name"
                                        class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                                        placeholder="cth: Mochi, Luna, Brownie"
                                        value="{{ old('name') }}" required>
                                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="species">
                                        Jenis Hewan <span class="required">*</span>
                                    </label>
                                    <select id="species" name="species"
                                        class="form-select {{ $errors->has('species') ? 'error' : '' }}"
                                        required onchange="updateBreedHints(this.value)">
                                        <option value="">— Pilih jenis —</option>
                                        <option value="kucing"  {{ old('species')=='kucing'  ? 'selected':'' }}>🐱 Kucing</option>
                                        <option value="anjing"  {{ old('species')=='anjing'  ? 'selected':'' }}>🐶 Anjing</option>
                                        <option value="kelinci" {{ old('species')=='kelinci' ? 'selected':'' }}>🐰 Kelinci</option>
                                        <option value="burung"  {{ old('species')=='burung'  ? 'selected':'' }}>🐦 Burung</option>
                                        <option value="hamster" {{ old('species')=='hamster' ? 'selected':'' }}>🐹 Hamster</option>
                                        <option value="ikan"    {{ old('species')=='ikan'    ? 'selected':'' }}>🐟 Ikan</option>
                                        <option value="lainnya" {{ old('species')=='lainnya' ? 'selected':'' }}>🐾 Lainnya</option>
                                    </select>
                                    @error('species')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="breed">
                                        Ras / Breed
                                        <span class="hint" id="breed-hint"></span>
                                    </label>
                                    <input type="text" id="breed" name="breed"
                                        class="form-input"
                                        placeholder="cth: Golden Retriever, Persia"
                                        value="{{ old('breed') }}">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="gender">
                                        Kelamin <span class="required">*</span>
                                    </label>
                                    <select id="gender" name="gender"
                                        class="form-select {{ $errors->has('gender') ? 'error' : '' }}"
                                        required>
                                        <option value="">— Pilih —</option>
                                        <option value="jantan" {{ old('gender')=='jantan' ? 'selected':'' }}>♂ Jantan</option>
                                        <option value="betina" {{ old('gender')=='betina' ? 'selected':'' }}>♀ Betina</option>
                                    </select>
                                    @error('gender')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="form-row three">
                                <div class="form-group">
                                    <label class="form-label" for="age">
                                        Usia <span class="required">*</span>
                                    </label>
                                    <input type="number" id="age" name="age"
                                        class="form-input {{ $errors->has('age') ? 'error' : '' }}"
                                        placeholder="0"
                                        min="0" max="30"
                                        value="{{ old('age') }}" required>
                                    @error('age')<div class="field-error">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="age_unit">Satuan Usia</label>
                                    <select id="age_unit" name="age_unit" class="form-select">
                                        <option value="tahun" {{ old('age_unit','tahun')=='tahun' ? 'selected':'' }}>Tahun</option>
                                        <option value="bulan" {{ old('age_unit')=='bulan' ? 'selected':'' }}>Bulan</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="weight">Berat (kg)</label>
                                    <input type="number" id="weight" name="weight"
                                        class="form-input"
                                        placeholder="cth: 3.5"
                                        step="0.1" min="0"
                                        value="{{ old('weight') }}">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="color">Warna / Corak</label>
                                    <input type="text" id="color" name="color"
                                        class="form-input"
                                        placeholder="cth: Oranye belang, Hitam putih"
                                        value="{{ old('color') }}">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="origin">Asal</label>
                                    <input type="text" id="origin" name="origin"
                                        class="form-input"
                                        placeholder="cth: Shelter Jakarta, Rescue Bandung"
                                        value="{{ old('origin') }}">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">📝 Deskripsi & Kepribadian</div>
                        </div>
                        <div class="panel-body">

                            <div class="form-group">
                                <label class="form-label" for="description">
                                    Deskripsi <span class="required">*</span>
                                </label>
                                <textarea id="description" name="description"
                                    class="form-textarea {{ $errors->has('description') ? 'error' : '' }}"
                                    placeholder="Ceritakan kepribadian, kebiasaan, dan keistimewaan hewan ini..."
                                    rows="4"
                                    maxlength="1000"
                                    oninput="updateCharCount(this, 'desc-count', 1000)"
                                    required>{{ old('description') }}</textarea>
                                <div class="char-counter"><span id="desc-count">0</span>/1000 karakter</div>
                                @error('description')<div class="field-error">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Sifat / Traits
                                    <span class="hint">Tekan Enter atau koma untuk tambah</span>
                                </label>
                                <div class="tags-wrap" id="tags-wrap" onclick="document.getElementById('tag-input').focus()">
                                    <div id="tags-container"></div>
                                    <input type="text" id="tag-input" class="tags-input"
                                        placeholder="cth: Jinak, Playful, Manja...">
                                </div>
                                <input type="hidden" name="traits" id="traits-hidden" value="{{ old('traits') }}">
                                <div class="tags-hint">Tambah sifat-sifat yang menggambarkan hewan ini</div>

                                {{-- Preset sifat --}}
                                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:10px;">
                                    @foreach(['Jinak','Playful','Tenang','Manja','Aktif','Suka Anak-anak','Cocok di Apartemen','Low Maintenance','Terlatih','Pintar','Ceria','Suka Bermain'] as $preset)
                                    <button type="button"
                                        onclick="addPresetTag('{{ $preset }}')"
                                        style="font-size:.72rem; font-weight:800; padding:4px 11px; border-radius:50px; border:1.5px solid var(--warm); background:var(--white); color:var(--brown2); cursor:pointer; transition:all .15s;"
                                        onmouseover="this.style.borderColor='var(--orange)';this.style.color='var(--orange)'"
                                        onmouseout="this.style.borderColor='var(--warm)';this.style.color='var(--brown2)'">
                                        + {{ $preset }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="special_needs">Kebutuhan Khusus</label>
                                <textarea id="special_needs" name="special_needs"
                                    class="form-textarea"
                                    placeholder="Ada kondisi medis, diet khusus, atau kebutuhan lain? Kosongkan jika tidak ada."
                                    rows="2">{{ old('special_needs') }}</textarea>
                            </div>

                        </div>
                    </div>

                    <!-- Kesehatan -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">🏥 Kondisi Kesehatan</div>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Vaksinasi</label>
                                    <select name="vaccinated" class="form-select">
                                        <option value="">— Pilih —</option>
                                        <option value="1" {{ old('vaccinated')=='1' ? 'selected':'' }}>✅ Sudah divaksin</option>
                                        <option value="0" {{ old('vaccinated')=='0' ? 'selected':'' }}>❌ Belum divaksin</option>
                                        <option value="partial" {{ old('vaccinated')=='partial' ? 'selected':'' }}>⚠️ Sebagian</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Steril / Kastrasi</label>
                                    <select name="sterilized" class="form-select">
                                        <option value="">— Pilih —</option>
                                        <option value="1" {{ old('sterilized')=='1' ? 'selected':'' }}>✅ Sudah steril</option>
                                        <option value="0" {{ old('sterilized')=='0' ? 'selected':'' }}>❌ Belum steril</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="health_notes">Catatan Kesehatan</label>
                                <textarea id="health_notes" name="health_notes"
                                    class="form-textarea"
                                    placeholder="Riwayat penyakit, obat rutin, kondisi fisik saat ini, dll."
                                    rows="2">{{ old('health_notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ═══ KOLOM KANAN ═══ -->
                <div>

                    <!-- Foto -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">📸 Foto Hewan</div>
                        </div>
                        <div class="panel-body">

                            <div class="upload-zone" id="upload-zone">
                                <input type="file" name="photo" id="photo-input"
                                    accept="image/jpeg,image/png,image/webp"
                                    onchange="previewImage(this)">
                                <div class="upload-icon">🐾</div>
                                <div class="upload-title">Klik atau drag foto ke sini</div>
                                <div class="upload-sub">JPG, PNG, atau WEBP</div>
                                <div class="upload-limit">Maks. 2MB · Rasio 4:3 atau 1:1 direkomendasikan</div>
                            </div>

                            <div class="preview-wrap" id="preview-wrap">
                                <img id="preview-img" src="" alt="Preview">
                                <button type="button" class="preview-remove" onclick="removeImage()">✕</button>
                            </div>

                            @error('photo')<div class="field-error" style="margin-top:8px">{{ $message }}</div>@enderror

                        </div>
                    </div>

                    <!-- Status -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">✅ Status Adopsi</div>
                        </div>
                        <div class="panel-body">
                            <div class="radio-group" id="status-group">
                                @foreach([
                                    ['available', '🟢', 'Tersedia', 'Siap diadopsi sekarang'],
                                    ['pending',   '🟡', 'Diproses', 'Sedang dalam proses adopsi'],
                                    ['adopted',   '🟣', 'Diadopsi', 'Sudah berhasil diadopsi'],
                                ] as [$val, $icon, $label, $sub])
                                <label class="radio-label {{ old('status','available') == $val ? 'checked' : '' }}"
                                       onclick="selectRadio(this)">
                                    <input type="radio" name="status" value="{{ $val }}"
                                        {{ old('status','available') == $val ? 'checked' : '' }}>
                                    <div class="radio-dot">
                                        @if(old('status','available') == $val)<div style="width:6px;height:6px;border-radius:50%;background:white;margin:auto"></div>@endif
                                    </div>
                                    <span>{{ $icon }} {{ $label }}</span>
                                    <span style="margin-left:auto; font-size:.75rem; color:var(--muted); font-weight:600">{{ $sub }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">📍 Lokasi Shelter</div>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label class="form-label" for="location">Kota / Lokasi</label>
                                <input type="text" id="location" name="location"
                                    class="form-input"
                                    placeholder="cth: Jakarta Selatan"
                                    value="{{ old('location') }}">
                            </div>
                            <div class="form-group" style="margin-bottom:0">
                                <label class="form-label" for="shelter_name">Nama Shelter</label>
                                <input type="text" id="shelter_name" name="shelter_name"
                                    class="form-input"
                                    placeholder="cth: Furever Shelter Utama"
                                    value="{{ old('shelter_name') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="panel">
                        <div class="panel-body">
                            <button type="submit" class="btn-submit">
                                🐾 Simpan & Tambahkan Hewan
                            </button>
                            <a href="{{ route('admin.animals.index') }}" class="btn-cancel">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>
            </div><!-- /form-grid -->

        </form>
    </div>
</div>

<script>
    // ── Image preview ──────────────────────────
    function previewImage(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2MB!');
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-wrap').classList.add('show');
            document.getElementById('upload-zone').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function removeImage() {
        document.getElementById('photo-input').value = '';
        document.getElementById('preview-wrap').classList.remove('show');
        document.getElementById('upload-zone').style.display = 'block';
    }

    // Drag & drop
    const zone = document.getElementById('upload-zone');
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const input = document.getElementById('photo-input');
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            previewImage(input);
        }
    });

    // ── Tags ───────────────────────────────────
    let tags = [];

    // Load old value if exists
    const oldTraits = document.getElementById('traits-hidden').value;
    if (oldTraits) {
        oldTraits.split(',').filter(t => t.trim()).forEach(t => addTag(t.trim()));
    }

    document.getElementById('tag-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const val = this.value.trim().replace(/,$/, '');
            if (val) addTag(val);
            this.value = '';
        }
        if (e.key === 'Backspace' && !this.value && tags.length) {
            removeTag(tags[tags.length - 1]);
        }
    });

    function addTag(text) {
        const t = text.trim();
        if (!t || tags.includes(t.toLowerCase())) return;
        tags.push(t.toLowerCase());
        renderTags();
    }

    function addPresetTag(text) {
        addTag(text);
    }

    function removeTag(text) {
        tags = tags.filter(t => t !== text.toLowerCase());
        renderTags();
    }

    function renderTags() {
        const container = document.getElementById('tags-container');
        container.innerHTML = '';
        tags.forEach(t => {
            const span = document.createElement('span');
            span.className = 'tag-item';
            span.innerHTML = `${t} <button type="button" onclick="removeTag('${t}')">✕</button>`;
            container.appendChild(span);
        });
        document.getElementById('traits-hidden').value = tags.join(',');
    }

    // ── Radio status ───────────────────────────
    function selectRadio(label) {
        document.querySelectorAll('.radio-label').forEach(l => {
            l.classList.remove('checked');
            const dot = l.querySelector('.radio-dot');
            dot.innerHTML = '';
        });
        label.classList.add('checked');
        label.querySelector('input[type="radio"]').checked = true;
        label.querySelector('.radio-dot').innerHTML = '<div style="width:6px;height:6px;border-radius:50%;background:white;margin:auto"></div>';
    }

    // ── Char counter ───────────────────────────
    function updateCharCount(el, countId, max) {
        document.getElementById(countId).textContent = el.value.length;
    }
    // Init
    const desc = document.getElementById('description');
    if (desc.value) updateCharCount(desc, 'desc-count', 1000);

    // ── Breed hints ────────────────────────────
    const breedHints = {
        kucing:  'cth: Persia, Maine Coon, Domestic Shorthair',
        anjing:  'cth: Golden Retriever, Poodle, Shih Tzu',
        kelinci: 'cth: Holland Lop, Mini Rex, Anggora',
        burung:  'cth: Lovebird, Kenari, Murai Batu',
        hamster: 'cth: Syrian, Roborovski, Campbell',
    };

    function updateBreedHints(species) {
        const hint = document.getElementById('breed-hint');
        hint.textContent = breedHints[species] ? '— ' + breedHints[species] : '';
        document.getElementById('breed').placeholder = breedHints[species] || 'Masukkan ras hewan';
    }
</script>

</body>
</html>