<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan — Furever Admin</title>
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
            --sb-width: 256px;
            --border:  #EDEDED;
            --green:   #2E7D32; --green-bg: #E8F5E9;
            --yellow:  #F57F17; --yellow-bg:#FFF8E1;
            --red:     #C62828; --red-bg:   #FFEBEE;
            --blue:    #1565C0; --blue-bg:  #E3F2FD;
        }

        body { font-family: 'Nunito', sans-serif; background: #F8F9FA; color: var(--text); display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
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

        /* ── MAIN ── */
        .main { margin-left: var(--sb-width); flex: 1; padding: 32px 36px 60px; }

        .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: .83rem; font-weight: 800; color: var(--orange); text-decoration: none; margin-bottom: 20px; }
        .back-link:hover { color: var(--brown); }

        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-family: 'Fredoka One', cursive; font-size: 1.8rem; color: var(--text); margin-bottom: 8px; }
        .header-meta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        .pill { display: inline-flex; align-items: center; gap: 5px; font-size: .78rem; font-weight: 800; padding: 6px 14px; border-radius: 50px; }
        .pill.pending  { background: var(--yellow-bg); color: var(--yellow); }
        .pill.approved { background: var(--green-bg);  color: var(--green); }
        .pill.rejected { background: var(--red-bg);    color: var(--red); }
        .meta-text { font-size: .82rem; font-weight: 600; color: var(--muted); }

        .detail-layout { display: grid; grid-template-columns: 1fr 300px; gap: 24px; align-items: start; }

        /* Section cards */
        .section-card { background: var(--white); border-radius: 18px; border: 1.5px solid var(--border); overflow: hidden; margin-bottom: 18px; }
        .section-card:last-child { margin-bottom: 0; }
        .section-head { padding: 18px 22px; border-bottom: 1.5px solid var(--border); display: flex; align-items: center; gap: 10px; }
        .section-title { font-family: 'Fredoka One', cursive; font-size: 1.05rem; color: var(--text); }
        .section-divider { flex: 1; height: 1.5px; background: var(--border); margin-left: 8px; }
        .section-body { padding: 20px 22px; }

        /* Field grid */
        .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .field-label { font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 5px; }
        .field-val { font-size: .92rem; font-weight: 800; color: var(--text); line-height: 1.4; }
        .field-val.muted { color: var(--muted); font-weight: 600; font-style: italic; }
        .field-val.green { color: var(--green); }
        .field-val.red   { color: var(--red); }
        .field-text-box { grid-column: 1/-1; background: var(--cream); border-radius: 10px; padding: 14px 16px; font-size: .88rem; font-weight: 600; color: var(--text); line-height: 1.75; white-space: pre-line; }
        .field-divider { grid-column: 1/-1; height: 1px; background: var(--border); }

        /* Right panel */
        .right-panel { display: flex; flex-direction: column; gap: 18px; }

        .animal-card { background: var(--white); border-radius: 18px; border: 1.5px solid var(--border); overflow: hidden; }
        .animal-photo { height: 180px; background: var(--warm); display: flex; align-items: center; justify-content: center; font-size: 5rem; }
        .animal-photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .animal-info { padding: 16px 18px; }
        .animal-name-big { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: var(--brown); margin-bottom: 3px; }
        .animal-meta-small { font-size: .78rem; color: var(--muted); font-weight: 600; margin-bottom: 12px; }
        .trait-chip { font-size: .7rem; font-weight: 800; padding: 3px 10px; border-radius: 50px; background: #FFF3E0; color: var(--orange); border: 1.5px solid var(--orange2); display: inline-block; margin: 2px; }
        .btn-view-animal { display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 10px; background: var(--orange); color: var(--white); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .85rem; border: none; border-radius: 10px; cursor: pointer; text-decoration: none; transition: background .18s; margin-top: 12px; }
        .btn-view-animal:hover { background: var(--brown); }

        .action-card { background: var(--white); border-radius: 18px; border: 1.5px solid var(--border); padding: 20px; }
        .action-title { font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 14px; }
        .btn-approve { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background: var(--green); color: #fff; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .9rem; border: none; border-radius: 12px; cursor: pointer; transition: opacity .18s; margin-bottom: 10px; }
        .btn-approve:hover { opacity: .85; }
        .btn-contact { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 11px; background: var(--blue-bg); color: var(--blue); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .9rem; border: 1.5px solid #90CAF9; border-radius: 12px; cursor: pointer; text-decoration: none; transition: background .18s; margin-bottom: 10px; }
        .btn-contact:hover { background: #BBDEFB; }
        .btn-reject { display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 10px; background: transparent; color: var(--red); font-family: 'Nunito', sans-serif; font-weight: 800; font-size: .88rem; border: none; cursor: pointer; transition: color .18s; margin-bottom: 14px; }
        .btn-reject:hover { color: var(--brown); }
        .admin-note-input { width: 100%; padding: 10px 12px; border: 1.5px solid var(--border); border-radius: 10px; font-family: 'Nunito', sans-serif; font-size: .82rem; font-weight: 600; color: var(--text); resize: vertical; min-height: 80px; outline: none; transition: border-color .2s; }
        .admin-note-input:focus { border-color: var(--orange); }
        .note-hint { font-size: .72rem; font-weight: 600; color: var(--muted); margin-top: 5px; }
        .already-done { text-align: center; padding: 10px; font-size: .82rem; font-weight: 700; color: var(--muted); }

        .alert { padding: 12px 18px; border-radius: 12px; font-size: .85rem; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .alert.success { background: var(--green-bg); color: var(--green); border: 1px solid #A5D6A7; }

        @media (max-width: 900px) { .detail-layout { grid-template-columns: 1fr; } .field-grid { grid-template-columns: 1fr; } }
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
        <a href="{{ route('admin.animals.index') }}" class="sb-link">Hewan</a>
        <a href="{{ route('admin.adoptions.index') }}" class="sb-link active">Pengajuan Adopsi</a>
        <a href="{{ route('admin.users.index') }}" class="sb-link">Pengguna</a>

        <div class="sb-group-label">Keuangan</div>
        <a href="#" class="sb-link">Donasi Masuk <span class="sb-badge">Soon</span></a>
        <a href="#" class="sb-link">Laporan <span class="sb-badge">Soon</span></a>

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

<!-- MAIN -->
<div class="main">

    <a href="{{ route('admin.adoptions.index') }}" class="back-link">Kembali ke Daftar Pengajuan</a>

    @if(session('success'))
        <div class="alert success">✓ {{ session('success') }}</div>
    @endif

    <div class="page-header">
        <h1>Detail Pengajuan: {{ $adoption->applicant_name ?? $adoption->user->name ?? '-' }}</h1>
        <div class="header-meta">
            <span class="pill {{ $adoption->status }}">
                {{ match($adoption->status) {
                    'pending'  => 'Menunggu Review',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default    => $adoption->status
                } }}
            </span>
            <span class="meta-text">
                Diajukan pada {{ $adoption->created_at->format('d M Y') }} • ID: #{{ str_pad($adoption->id, 4, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>

    <div class="detail-layout">

        <!-- ═══ KIRI ═══ -->
        <div>

            <!-- Informasi Pribadi -->
            <div class="section-card">
                <div class="section-head">
                    <div class="section-title">Informasi Pribadi</div>
                    <div class="section-divider"></div>
                </div>
                <div class="section-body">
                    <div class="field-grid">
                        <div>
                            <div class="field-label">Nama Lengkap</div>
                            <div class="field-val">{{ $adoption->applicant_name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="field-label">Pekerjaan</div>
                            <div class="field-val {{ empty($adoption->applicant_job) ? 'muted' : '' }}">
                                {{ $adoption->applicant_job ?: 'Tidak diisi' }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Email</div>
                            <div class="field-val">{{ $adoption->user->email ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="field-label">Nomor WhatsApp</div>
                            <div class="field-val">
                                {{ $adoption->applicant_phone ? '+62 '.$adoption->applicant_phone : '-' }}
                            </div>
                        </div>
                        <div style="grid-column:1/-1">
                            <div class="field-label">Alamat</div>
                            <div class="field-val">{{ $adoption->applicant_address ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lingkungan Rumah -->
            <div class="section-card">
                <div class="section-head">
                    <div class="section-title">Lingkungan Rumah</div>
                    <div class="section-divider"></div>
                </div>
                <div class="section-body">
                    <div class="field-grid">
                        <div>
                            <div class="field-label">Tipe Rumah</div>
                            <div class="field-val">
                                {{ ['rumah'=>'🏠 Rumah Tapak','apartemen'=>'🏢 Apartemen','kost'=>'🏘 Kost/Kontrakan','lainnya'=>'📍 Lainnya'][$adoption->home_type] ?? ucfirst($adoption->home_type ?? '-') }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Hewan Peliharaan Lain</div>
                            <div class="field-val">
                                {{ $adoption->other_pets_desc ?: '❌ Tidak ada' }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Halaman / Yard</div>
                            <div class="field-val {{ $adoption->has_yard ? 'green' : 'muted' }}">
                                {{ $adoption->has_yard ? '✅ Ada' : '❌ Tidak ada' }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Pagar Pengaman</div>
                            <div class="field-val {{ $adoption->has_fence ? 'green' : 'muted' }}">
                                {{ $adoption->has_fence ? '✅ Berpagar' : '❌ Tidak ada' }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Penghuni Dewasa</div>
                            <div class="field-val">{{ $adoption->adults_count ?? '-' }} orang</div>
                        </div>
                        <div>
                            <div class="field-label">Anak-anak (&lt;12 thn)</div>
                            <div class="field-val">{{ $adoption->children_count ?? '0' }} orang</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengalaman & Motivasi -->
            <div class="section-card">
                <div class="section-head">
                    <div class="section-title">Pengalaman & Motivasi</div>
                    <div class="section-divider"></div>
                </div>
                <div class="section-body">
                    <div class="field-grid">
                        <div>
                            <div class="field-label">Pernah Pelihara Hewan?</div>
                            <div class="field-val {{ $adoption->has_experience === 'ya' ? 'green' : '' }}">
                                {{ $adoption->has_experience === 'ya' ? '✅ Ya, pernah' : '❌ Belum pernah' }}
                            </div>
                        </div>
                        <div>
                            <div class="field-label">Waktu per Hari</div>
                            <div class="field-val">{{ $adoption->daily_time ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="field-label">Penjaga saat Bepergian</div>
                            <div class="field-val">{{ ucfirst($adoption->caretaker ?? '-') }}</div>
                        </div>
                        <div class="field-divider"></div>
                        <div style="grid-column:1/-1">
                            <div class="field-label">Motivasi Adopsi</div>
                            <div class="field-text-box">{{ $adoption->message ?: '-' }}</div>
                        </div>

                        @if($adoption->admin_note)
                        <div class="field-divider"></div>
                        <div style="grid-column:1/-1">
                            <div class="field-label">Catatan Admin</div>
                            <div class="field-text-box" style="background:var(--yellow-bg);color:var(--yellow)">
                                {{ $adoption->admin_note }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- ═══ KANAN ═══ -->
        <div class="right-panel">

            <!-- Animal card -->
            <div class="animal-card">
                <div class="animal-photo">
                    @if($adoption->animal?->photo)
                        <img src="{{ asset('storage/'.$adoption->animal->photo) }}" alt="{{ $adoption->animal->name }}">
                    @else
                        {{ match(strtolower($adoption->animal?->species ?? '')) {
                            'kucing'=>'🐱','anjing'=>'🐕','kelinci'=>'🐰','burung'=>'🦜',default=>'🐾'
                        } }}
                    @endif
                </div>
                <div class="animal-info">
                    <div class="animal-name-big">{{ $adoption->animal->name ?? '-' }}</div>
                    <div class="animal-meta-small">
                        {{ $adoption->animal->breed ?? $adoption->animal?->species ?? '-' }}
                        • {{ $adoption->animal->age ?? '-' }} {{ $adoption->animal->age_unit ?? 'thn' }}
                    </div>
                    @if(!empty($adoption->animal?->traits))
                    <div>
                        @foreach(array_slice((array)$adoption->animal->traits, 0, 3) as $trait)
                            <span class="trait-chip">{{ $trait }}</span>
                        @endforeach
                    </div>
                    @endif
                    <a href="{{ route('animals.show', $adoption->animal_id) }}" class="btn-view-animal" target="_blank">
                        Lihat Profil Lengkap
                    </a>
                </div>
            </div>

            <!-- Action panel -->
            <div class="action-card">
                <div class="action-title">Tindakan Admin</div>

                @if($adoption->status === 'pending')
                    <form action="{{ route('admin.adoptions.approve', $adoption->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="admin_note" id="note_approve">
                        <button type="submit" class="btn-approve"
                            onclick="document.getElementById('note_approve').value=document.getElementById('adminNote').value">
                            Setujui Pengajuan
                        </button>
                    </form>

                    <a href="https://wa.me/62{{ ltrim(preg_replace('/[^0-9]/', '', $adoption->applicant_phone ?? ''), '0') }}"
                       target="_blank" class="btn-contact">
                        Hubungi Pemohon
                    </a>

                    <form action="{{ route('admin.adoptions.reject', $adoption->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="admin_note" id="note_reject">
                        <button type="submit" class="btn-reject"
                            onclick="document.getElementById('note_reject').value=document.getElementById('adminNote').value">
                            Tolak Pengajuan
                        </button>
                    </form>

                    <textarea id="adminNote" class="admin-note-input"
                        placeholder="Catatan untuk pemohon (opsional)..."
                        rows="3">{{ $adoption->admin_note ?? '' }}</textarea>
                    <div class="note-hint">Catatan ini akan dikirimkan ke pemohon saat update status.</div>

                @else
                    <div class="already-done">
                        @if($adoption->status === 'approved')
                            <div style="font-size:2rem;margin-bottom:8px">✅</div>
                            <div style="font-weight:800;color:var(--green)">Pengajuan Disetujui</div>
                        @else
                            <div style="font-size:2rem;margin-bottom:8px">🚫</div>
                            <div style="font-weight:800;color:var(--red)">Pengajuan Ditolak</div>
                        @endif
                        @if($adoption->admin_note)
                            <div style="margin-top:8px;font-size:.78rem;color:var(--muted)">{{ $adoption->admin_note }}</div>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

</body>
</html>