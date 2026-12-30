<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hewan — Furever Admin</title>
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
            --green:   #2E7D32; --green-bg: #E8F5E9;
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
        .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 64px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-back { display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; font-weight: 800; color: var(--muted); text-decoration: none; padding: 6px 12px; border-radius: 8px; border: 1.5px solid var(--border); transition: all .18s; }
        .topbar-back:hover { border-color: var(--orange); color: var(--orange); }
        .topbar-title { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--text); }
        .content { padding: 32px; flex: 1; }

        /* ═══ FORM LAYOUT ═══ */
        .form-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }

        /* ═══ PANELS ═══ */
        .panel { background: var(--white); border-radius: 18px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 20px; }
        .panel:last-child { margin-bottom: 0; }
        .panel-header { padding: 18px 24px 16px; border-bottom: 1px solid var(--border); }
        .panel-title { font-family: 'Fredoka One', cursive; font-size: 1.05rem; color: var(--text); display: flex; align-items: center; gap: 8px; }
        .panel-body { padding: 24px; }

        /* ═══ FORM FIELDS ═══ */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row.three { grid-template-columns: 1fr 1fr 1fr; }
        .form-row.full  { grid-template-columns: 1fr; }
        .form-group { margin-bottom: 20px; }
        .form-group:last-child { margin-bottom: 0; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 800; color: var(--brown); margin-bottom: 8px; }
        .form-label .required { color: var(--orange); margin-left: 2px; }
        .form-label .hint { font-weight: 600; color: var(--muted); font-size: 0.78rem; margin-left: 6px; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 11px 14px; border: 2px solid var(--warm); border-radius: 12px; font-family: 'Nunito', sans-serif; font-size: 0.92rem; font-weight: 600; color: var(--text); background: var(--white); outline: none; transition: border-color .2s, box-shadow .2s; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--orange); box-shadow: 0 0 0 4px rgba(232,116,42,.08); }
        .form-input::placeholder, .form-textarea::placeholder { color: var(--muted); font-weight: 600; }
        .form-input.error, .form-select.error, .form-textarea.error { border-color: var(--error); }
        .form-textarea { resize: vertical; min-height: 100px; line-height: 1.6; }
        .field-error { font-size: 0.78rem; font-weight: 700; color: var(--error); margin-top: 5px; }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%239C7455' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }

        /* Tags */
        .tags-wrap { border: 2px solid var(--warm); border-radius: 12px; padding: 8px 10px; display: flex; flex-wrap: wrap; gap: 6px; cursor: text; transition: border-color .2s, box-shadow .2s; min-height: 46px; align-items: center; }
        .tags-wrap:focus-within { border-color: var(--orange); box-shadow: 0 0 0 4px rgba(232,116,42,.08); }
        .tag-item { display: inline-flex; align-items: center; gap: 5px; background: #FFF3E0; border: 1.5px solid var(--orange2); color: var(--orange); font-size: 0.78rem; font-weight: 800; padding: 3px 10px; border-radius: 50px; }
        .tag-item button { background: none; border: none; cursor: pointer; color: var(--orange); font-size: 0.75rem; line-height: 1; padding: 0; font-weight: 900; }
        .tags-input { border: none; outline: none; font-family: 'Nunito', sans-serif; font-size: 0.88rem; font-weight: 600; color: var(--text); background: transparent; min-width: 120px; flex: 1; }
        .tags-input::placeholder { color: var(--muted); }
        .tags-hint { font-size: 0.75rem; font-weight: 600; color: var(--muted); margin-top: 5px; }

        /* Photo */
        .current-photo { border-radius: 14px; overflow: hidden; margin-bottom: 14px; position: relative; }
        .current-photo img { width: 100%; height: 200px; object-fit: cover; display: block; }
        .current-photo-label { position: absolute; bottom: 8px; left: 8px; background: rgba(0,0,0,.55); color: white; font-size: .72rem; font-weight: 800; padding: 4px 10px; border-radius: 50px; }
        .upload-zone { border: 2.5px dashed var(--orange2); border-radius: 16px; background: #FFFAF5; padding: 24px 20px; text-align: center; cursor: pointer; transition: all .2s; position: relative; }
        .upload-zone:hover, .upload-zone.dragover { border-color: var(--orange); background: #FFF3E0; }
        .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-icon { font-size: 2rem; margin-bottom: 8px; }
        .upload-title { font-family: 'Fredoka One', cursive; font-size: .95rem; color: var(--brown); margin-bottom: 3px; }
        .upload-sub { font-size: 0.75rem; font-weight: 600; color: var(--muted); }
        .preview-wrap { position: relative; border-radius: 14px; overflow: hidden; margin-top: 14px; display: none; }
        .preview-wrap.show { display: block; }
        .preview-wrap img { width: 100%; height: 200px; object-fit: cover; display: block; border-radius: 14px; }
        .preview-remove { position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,.55); color: white; border: none; border-radius: 50%; width: 28px; height: 28px; cursor: pointer; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; transition: background .18s; }
        .preview-remove:hover { background: var(--error); }

        /* Status badge */
        .status-current { display: inline-flex; align-items: center; gap: 6px; font-size: .78rem; font-weight: 800; padding: 5px 12px; border-radius: 50px; margin-bottom: 10px; }
        .status-current.available { background: var(--green-bg); color: var(--green); }
        .status-current.pending   { background: #FFF8E1; color: #F57F17; }
        .status-current.adopted   { background: #E3F2FD; color: #1565C0; }

        /* Buttons */
        .btn-submit { width: 100%; padding: 13px; background: var(--orange); color: var(--white); border: none; border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.95rem; cursor: pointer; transition: background .2s, transform .15s; display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px; }
        .btn-submit:hover { background: var(--brown); transform: translateY(-1px); }
        .btn-cancel { width: 100%; padding: 11px; background: transparent; color: var(--muted); border: 2px solid var(--warm); border-radius: 50px; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem; cursor: pointer; text-align: center; text-decoration: none; display: block; transition: all .18s; margin-bottom: 10px; }
        .btn-cancel:hover { border-color: var(--orange); color: var(--orange); }
        .btn-delete { width: 100%; padding: 10px; background: transparent; color: var(--error); border: none; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.85rem; cursor: pointer; text-align: center; transition: color .18s; }
        .btn-delete:hover { color: var(--brown); }

        /* Error banner */
        .error-banner { background: var(--error-bg); border: 1.5px solid #FFCDD2; border-radius: 14px; padding: 14px 18px; margin-bottom: 24px; font-size: 0.85rem; font-weight: 700; color: var(--error); }
        .error-banner ul { list-style: none; display: flex; flex-direction: column; gap: 4px; }
        .error-banner ul li::before { content: '✕ '; }

        .char-counter { font-size: 0.72rem; font-weight: 700; color: var(--muted); text-align: right; margin-top: 4px; }

        @media (max-width: 1100px) { .form-grid { grid-template-columns: 1fr; } }
        @media (max-width: 900px)  { .form-row { grid-template-columns: 1fr; } .form-row.three { grid-template-columns: 1fr 1fr; } }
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
        <div class="sb-group-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link">Dashboard</a>

        <div class="sb-group-label">Kelola Data</div>
        <a href="{{ route('admin.animals.index') }}" class="sb-link active">Hewan</a>
        <a href="{{ route('admin.adoptions.index') }}" class="sb-link">Pengajuan Adopsi</a>
        <a href="{{ route('admin.users.index') }}" class="sb-link">Pengguna</a>
        <div class="sb-group-label">Keuangan</div>
        <a href="#" class="sb-link">Donasi Masuk <span class="sb-badge">Soon</span></a>
        <a href="{{ route('admin.laporan') }}" class="sb-link">Laporan</a>

        <div class="sb-group-label">Sistem</div>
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
            <a href="{{ route('admin.animals.index') }}" class="topbar-back">Kembali</a>
            <div class="topbar-title">Edit: {{ $animal->name }}</div>
        </div>
    </header>

    <div class="content">

        @if($errors->any())
        <div class="error-banner">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.animals.update', $animal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-grid">

                <!-- ═══ KOLOM KIRI ═══ -->
                <div>

                    <!-- Identitas -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"> Identitas Hewan</div>
                        </div>
                        <div class="panel-body">

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Nama Hewan <span class="required">*</span></label>
                                    <input type="text" name="name"
                                        class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                                        value="{{ old('name', $animal->name) }}" required>
                                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Jenis Hewan <span class="required">*</span></label>
                                    <select name="species" class="form-select {{ $errors->has('species') ? 'error' : '' }}" required onchange="updateBreedHints(this.value)">
                                        <option value="">— Pilih jenis —</option>
                                        @foreach(['kucing'=>'Kucing','anjing'=>'Anjing','kelinci'=>'Kelinci','burung'=>'Burung'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('species',$animal->species)===$val ? 'selected':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('species')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Ras / Breed <span class="hint" id="breed-hint"></span></label>
                                    <input type="text" name="breed" class="form-input"
                                        placeholder="cth: Golden Retriever, Persia"
                                        value="{{ old('breed', $animal->breed) }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kelamin <span class="required">*</span></label>
                                    <select name="gender" class="form-select {{ $errors->has('gender') ? 'error' : '' }}" required>
                                        <option value="">— Pilih —</option>
                                        <option value="jantan" {{ old('gender',$animal->gender)==='jantan' ? 'selected':'' }}>♂ Jantan</option>
                                        <option value="betina" {{ old('gender',$animal->gender)==='betina' ? 'selected':'' }}>♀ Betina</option>
                                    </select>
                                    @error('gender')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="form-row three">
                                <div class="form-group">
                                    <label class="form-label">Usia <span class="required">*</span></label>
                                    <input type="number" name="age"
                                        class="form-input {{ $errors->has('age') ? 'error' : '' }}"
                                        min="0" max="30"
                                        value="{{ old('age', $animal->age) }}" required>
                                    @error('age')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Satuan Usia</label>
                                    <select name="age_unit" class="form-select">
                                        <option value="tahun" {{ old('age_unit',$animal->age_unit)==='tahun' ? 'selected':'' }}>Tahun</option>
                                        <option value="bulan" {{ old('age_unit',$animal->age_unit)==='bulan' ? 'selected':'' }}>Bulan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Berat (kg)</label>
                                    <input type="number" name="weight" class="form-input"
                                        step="0.1" min="0"
                                        value="{{ old('weight', $animal->weight) }}">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Warna / Corak</label>
                                    <input type="text" name="color" class="form-input"
                                        placeholder="cth: Oranye belang"
                                        value="{{ old('color', $animal->color) }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Asal</label>
                                    <input type="text" name="origin" class="form-input"
                                        placeholder="cth: Rescue Bandung"
                                        value="{{ old('origin', $animal->origin) }}">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">Deskripsi & Kepribadian</div>
                        </div>
                        <div class="panel-body">

                            <div class="form-group">
                                <label class="form-label">Deskripsi <span class="required">*</span></label>
                                <textarea name="description"
                                    class="form-textarea {{ $errors->has('description') ? 'error' : '' }}"
                                    rows="4" maxlength="1000"
                                    oninput="updateCharCount(this, 'desc-count', 1000)"
                                    required>{{ old('description', $animal->description) }}</textarea>
                                <div class="char-counter"><span id="desc-count">{{ strlen(old('description', $animal->description ?? '')) }}</span>/1000 karakter</div>
                                @error('description')<div class="field-error">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Sifat / Traits
                                    <span class="hint">Tekan Enter atau koma untuk tambah</span>
                                </label>
                                <div class="tags-wrap" onclick="document.getElementById('tag-input').focus()">
                                    <div id="tags-container"></div>
                                    <input type="text" id="tag-input" class="tags-input" placeholder="Tambah sifat...">
                                </div>
                                <input type="hidden" name="traits" id="traits-hidden"
                                    value="{{ old('traits', is_array($animal->traits) ? implode(',', $animal->traits) : $animal->traits) }}">
                                <div class="tags-hint">Tambah sifat-sifat yang menggambarkan hewan ini</div>
                                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:10px;">
                                    @foreach(['Jinak','Playful','Tenang','Manja','Aktif','Suka Anak-anak','Cocok di Apartemen','Low Maintenance','Terlatih','Pintar','Ceria','Suka Bermain'] as $preset)
                                    <button type="button" onclick="addPresetTag('{{ $preset }}')"
                                        style="font-size:.72rem;font-weight:800;padding:4px 11px;border-radius:50px;border:1.5px solid var(--warm);background:var(--white);color:var(--brown2);cursor:pointer;transition:all .15s;"
                                        onmouseover="this.style.borderColor='var(--orange)';this.style.color='var(--orange)'"
                                        onmouseout="this.style.borderColor='var(--warm)';this.style.color='var(--brown2)'">
                                        + {{ $preset }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Kebutuhan Khusus</label>
                                <textarea name="special_needs" class="form-textarea" rows="2"
                                    placeholder="Ada kondisi medis atau kebutuhan khusus? Kosongkan jika tidak ada.">{{ old('special_needs', $animal->special_needs) }}</textarea>
                            </div>

                        </div>
                    </div>

                    <!-- Kesehatan -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">Kondisi Kesehatan</div>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Vaksinasi</label>
                                    <select name="vaccinated" class="form-select">
                                        <option value="">— Pilih —</option>
                                        <option value="1"       {{ old('vaccinated',$animal->vaccinated)==='1'       ? 'selected':'' }}>Sudah divaksin</option>
                                        <option value="0"       {{ old('vaccinated',$animal->vaccinated)==='0'       ? 'selected':'' }}>Belum divaksin</option>
                                        <option value="partial" {{ old('vaccinated',$animal->vaccinated)==='partial' ? 'selected':'' }}>Sebagian</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Steril / Kastrasi</label>
                                    <select name="sterilized" class="form-select">
                                        <option value="">— Pilih —</option>
                                        <option value="1" {{ old('sterilized',$animal->sterilized)==='1' ? 'selected':'' }}>✅ Sudah steril</option>
                                        <option value="0" {{ old('sterilized',$animal->sterilized)==='0' ? 'selected':'' }}>❌ Belum steril</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catatan Kesehatan</label>
                                <textarea name="health_notes" class="form-textarea" rows="2"
                                    placeholder="Riwayat penyakit, obat rutin, kondisi fisik saat ini, dll.">{{ old('health_notes', $animal->health_notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ═══ KOLOM KANAN ═══ -->
                <div>

                    <!-- Foto -->
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title">Foto Hewan</div>
                        </div>
                        <div class="panel-body">

                            {{-- Foto yang sudah ada --}}
                            @if($animal->photo)
                            <div class="current-photo" id="current-photo-wrap">
                                <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                                <span class="current-photo-label">Foto saat ini</span>
                            </div>
                            @endif

                            <div class="upload-zone" id="upload-zone">
                                <input type="file" name="photo" id="photo-input"
                                    accept="image/jpeg,image/png,image/webp"
                                    onchange="previewImage(this)">
                                <div class="upload-icon">🔄</div>
                                <div class="upload-title">{{ $animal->photo ? 'Ganti foto' : 'Upload foto' }}</div>
                                <div class="upload-sub">JPG, PNG, atau WEBP · Maks. 2MB</div>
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
                            <div class="panel-title">Status Hewan</div>
                        </div>
                        <div class="panel-body">
                            <div class="form-group" style="margin-bottom:0">
                                <div class="status-current {{ $animal->status }}">
                                    {{ match($animal->status) { 'available'=>'Tersedia', 'pending'=>'Dalam Proses', 'adopted'=>'Sudah Diadopsi', default=>ucfirst($animal->status) } }}
                                </div>
                                <label class="form-label">Ubah Status</label>
                                <select name="status" class="form-select">
                                    <option value="available" {{ old('status',$animal->status)==='available' ? 'selected':'' }}>Available — Tersedia</option>
                                    <option value="pending"   {{ old('status',$animal->status)==='pending'   ? 'selected':'' }}>Pending — Dalam Proses Adopsi</option>
                                    <option value="adopted"   {{ old('status',$animal->status)==='adopted'   ? 'selected':'' }}>Adopted — Sudah Diadopsi</option>
                                </select>
                            </div>
                        </div>
                    </div>

                  

                  <!-- Actions -->
                    <div class="panel">
                        <div class="panel-body">
                            <button type="submit" class="btn-submit">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.animals.index') }}" class="btn-cancel">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </form>  {{-- ← form utama ditutup di sini --}}

        {{-- Form hapus di LUAR form utama --}}
        <form action="{{ route('admin.animals.destroy', $animal->id) }}" method="POST"
              onsubmit="return confirm('Hapus {{ addslashes($animal->name) }} secara permanen?')"
              style="margin-top:10px">
            @csrf @method('DELETE')
            <button type="submit" class="btn-delete" style="width:100%;padding:10px;background:transparent;color:#D32F2F;border:none;font-family:'Nunito',sans-serif;font-weight:800;font-size:.85rem;cursor:pointer;">
                🗑 Hapus Hewan Ini
            </button>
        </form>

    </div>
</div>

<script>
    // ── Image preview ──
    function previewImage(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) { alert('Ukuran foto maksimal 2MB!'); input.value = ''; return; }
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-wrap').classList.add('show');
            document.getElementById('upload-zone').style.display = 'none';
            const cp = document.getElementById('current-photo-wrap');
            if (cp) cp.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function removeImage() {
        document.getElementById('photo-input').value = '';
        document.getElementById('preview-wrap').classList.remove('show');
        document.getElementById('upload-zone').style.display = 'block';
        const cp = document.getElementById('current-photo-wrap');
        if (cp) cp.style.display = 'block';
    }

    // Drag & drop
    const zone = document.getElementById('upload-zone');
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault(); zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const input = document.getElementById('photo-input');
            const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
            previewImage(input);
        }
    });

    // ── Tags ──
    let tags = [];
    const oldTraits = document.getElementById('traits-hidden').value;
    if (oldTraits) oldTraits.split(',').filter(t => t.trim()).forEach(t => addTag(t.trim()));

    document.getElementById('tag-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const val = this.value.trim().replace(/,$/, '');
            if (val) addTag(val);
            this.value = '';
        }
        if (e.key === 'Backspace' && !this.value && tags.length) removeTag(tags[tags.length - 1]);
    });

    function addTag(text) {
        const t = text.trim();
        if (!t || tags.map(x=>x.toLowerCase()).includes(t.toLowerCase())) return;
        tags.push(t);
        renderTags();
    }
    function addPresetTag(text) { addTag(text); }
    function removeTag(text) { tags = tags.filter(t => t.toLowerCase() !== text.toLowerCase()); renderTags(); }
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

    // ── Char counter ──
    function updateCharCount(el, countId, max) {
        document.getElementById(countId).textContent = el.value.length;
    }

    // ── Breed hints ──
    const breedHints = {
        kucing: 'cth: Persia, Maine Coon, DSH',
        anjing: 'cth: Golden Retriever, Poodle',
        kelinci: 'cth: Holland Lop, Anggora',
        burung: 'cth: Lovebird, Kenari',
    };
    function updateBreedHints(species) {
        const hint = document.getElementById('breed-hint');
        hint.textContent = breedHints[species] ? '— ' + breedHints[species] : '';
    }
    // Init breed hint based on current species
    updateBreedHints('{{ $animal->species }}');
</script>

</body>
</html>