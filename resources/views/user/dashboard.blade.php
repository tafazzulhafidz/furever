<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user_dashboard.css') }}">

    <style>
        /* Biar rekomendasi full sampai kanan */
        .reco-full-row {
            display: grid;
            grid-template-columns: 1fr !important;
            width: 100%;
        }

        .reco-full-panel {
            width: 100%;
            grid-column: 1 / -1;
        }

        .reco-full-row .panel-body {
            width: 100%;
        }

        .reco-full-row .reco-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            width: 100%;
        }

        .reco-full-row .reco-card {
            width: 100%;
        }

        @media (max-width: 1400px) {
            .reco-full-row .reco-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .reco-full-row .reco-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .reco-full-row .reco-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- ════ SIDEBAR ════ -->
<aside class="sidebar">

    <!-- Logo -->
    <div class="sb-logo" style="display: flex; justify-content: center; align-items: center;">
        <a href="{{ route('home') }}">Fur<span>ever</span>🐾</a>
    </div>

    <!-- Profile section -->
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

    <!-- Nav -->
    <nav class="sb-nav">
        <a href="{{ route('user.dashboard') }}" class="sb-link active">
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
        <a href="{{ route('user.settings') }}" class="sb-link">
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

    <!-- Greeting -->
    <div class="greeting">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Siap menemukan teman berbulu Anda?</p>
    </div>

    <!-- Stats -->
    @php
        $pendingCount  = \App\Models\Adoption::where('user_id', auth()->id())->where('status','pending')->count();
        $approvedCount = \App\Models\Adoption::where('user_id', auth()->id())->where('status','approved')->count();
        $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
        $totalCount    = \App\Models\Adoption::where('user_id', auth()->id())->count();
    @endphp

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon-wrap orange">⏳</div>
            <div>
                <div class="stat-val">{{ $pendingCount }}</div>
                <div class="stat-label">Dalam Proses</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap green">✅</div>
            <div>
                <div class="stat-val">{{ $approvedCount }}</div>
                <div class="stat-label">Adopsi Berhasil</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap pink">💛</div>
            <div>
                <div class="stat-val">{{ $wishlistCount }}</div>
                <div class="stat-label">Hewan Favorit</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap purple">📋</div>
            <div>
                <div class="stat-val">{{ $totalCount }}</div>
                <div class="stat-label">Total Pengajuan</div>
            </div>
        </div>
    </div>

    <!-- Status Adopsi + Profil -->
    <div class="dash-row">

        <!-- Status Pengajuan Terbaru -->
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">Status Pengajuan Adopsi</div>
                <a href="{{ route('adoptions.history') }}" class="panel-link">Lihat semua</a>
            </div>

            @php
                $latestAdoption = \App\Models\Adoption::with('animal')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->first();
            @endphp

            @if($latestAdoption)
                <div class="adoption-tracker">
                    <div class="tracker-header">
                        <div>
                            <div class="tracker-name">{{ $latestAdoption->animal->name ?? 'Hewan' }}</div>
                            <div class="tracker-meta">Diajukan {{ $latestAdoption->created_at->diffForHumans() }}</div>
                        </div>

                        <a href="{{ route('animals.show', $latestAdoption->animal_id) }}" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>

                    @php
                        $currentStep = match($latestAdoption->status) {
                            'pending'  => 1,
                            'approved' => 3,
                            'rejected' => 1,
                            default    => 0,
                        };
                    @endphp

                    <div class="steps-track">

                        <div class="step-item">
                            <div class="step-dot done">✓</div>
                            <div class="step-label active">Diajukan</div>
                        </div>

                        <div class="step-line {{ $currentStep >= 1 ? 'done' : '' }}"></div>

                        <div class="step-item">
                            <div class="step-dot {{ $currentStep >= 1 ? ($currentStep == 1 ? 'current' : 'done') : 'todo' }}">
                                {{ $currentStep >= 2 ? '✓' : '2' }}
                            </div>
                            <div class="step-label {{ $currentStep >= 1 ? 'active' : '' }}">
                                Sedang<br>Diproses
                            </div>
                        </div>

                        <div class="step-line {{ $currentStep >= 2 ? 'done' : '' }}"></div>

                        <div class="step-item">
                            <div class="step-dot {{ $currentStep >= 2 ? 'done' : 'todo' }}">
                                {{ $currentStep >= 2 ? '✓' : '3' }}
                            </div>
                            <div class="step-label {{ $currentStep >= 2 ? 'active' : '' }}">
                                Adopsi<br>Disetujui
                            </div>
                        </div>

                        <div class="step-line {{ $currentStep >= 3 ? 'done' : '' }}"></div>

                        <div class="step-item">
                            <div class="step-dot {{ $currentStep >= 3 ? 'done' : 'todo' }}">
                                {{ $currentStep >= 3 ? '✓' : '4' }}
                            </div>
                            <div class="step-label {{ $currentStep >= 3 ? 'active' : '' }}">
                                Pembayaran &<br>Kirim
                            </div>
                        </div>
                    </div>

                    @if($latestAdoption->status === 'rejected')
                        <div style="margin-top:16px; padding:12px 16px; background:var(--red-bg); border-radius:12px; font-size:.82rem; font-weight:700; color:var(--red);">
                            ✕ Pengajuan ini ditolak.
                            @if($latestAdoption->admin_note)
                                {{ $latestAdoption->admin_note }}
                            @endif
                        </div>
                    @endif
                </div>
            @else
                <div class="tracker-empty">
                    <span class="e-icon">🐾</span>
                    <p>Belum ada pengajuan adopsi.<br>Yuk mulai cari sahabat berbulumu!</p>
                    <a href="{{ route('animals.index') }}" class="btn-start">Lihat Hewan Tersedia</a>
                </div>
            @endif
        </div>

        <!-- Kelengkapan Profil -->
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">Kelengkapan Profil</div>
            </div>

            @php
                $hasPhone    = !empty(auth()->user()->phone ?? null);
                $hasAddress  = !empty(auth()->user()->address ?? null);
                $hasHomeInfo = !empty(auth()->user()->home_type ?? null);
                $hasDocument = !empty(auth()->user()->id_document ?? null);

                $done = collect([$hasPhone, $hasAddress, $hasHomeInfo, $hasDocument])->filter()->count();
                $pct  = round(($done / 4) * 100);
                $dashOffset = round(283 - ($pct / 100) * 283);
            @endphp

            <div class="profile-completion">
                <div class="ring-wrap">
                    <svg width="110" height="110" viewBox="0 0 110 110">
                        <circle class="ring-bg" cx="55" cy="55" r="45"/>
                        <circle class="ring-fill" cx="55" cy="55" r="45" stroke-dashoffset="{{ $dashOffset }}"/>
                    </svg>

                    <div class="ring-text">
                        <span class="ring-pct">{{ $pct }}%</span>
                        <span class="ring-sub">Lengkap</span>
                    </div>
                </div>

                <div class="checklist">
                    <div class="check-item {{ $hasPhone ? 'done' : '' }}">
                        <span class="check-dot {{ $hasPhone ? 'done' : 'todo' }}">{{ $hasPhone ? '✓' : '' }}</span>
                        Nomor telepon
                    </div>

                    <div class="check-item {{ $hasAddress ? 'done' : '' }}">
                        <span class="check-dot {{ $hasAddress ? 'done' : 'todo' }}">{{ $hasAddress ? '✓' : '' }}</span>
                        Alamat rumah
                    </div>

                    <div class="check-item {{ $hasHomeInfo ? 'done' : '' }}">
                        <span class="check-dot {{ $hasHomeInfo ? 'done' : 'todo' }}">{{ $hasHomeInfo ? '✓' : '' }}</span>
                        Info kondisi rumah
                    </div>

                    <div class="check-item {{ $hasDocument ? 'done' : '' }}">
                        <span class="check-dot {{ $hasDocument ? 'done' : 'todo' }}">{{ $hasDocument ? '✓' : '' }}</span>
                        Dokumen pendukung
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="btn-complete">Lengkapi Sekarang</a>
            </div>
        </div>

    </div>

    <!-- Rekomendasi Hewan Full Sampai Kanan -->
    <div class="dash-row reco-full-row">

        <div class="panel reco-full-panel">
            <div class="panel-head">
                <div class="panel-title">Rekomendasi untuk Kamu</div>
                <a href="{{ route('animals.index') }}" class="panel-link">Lihat semua</a>
            </div>

            <div class="panel-body">
                @php
                    $recommended = \App\Models\Animal::where('status', 'available')
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp

                @if($recommended->count() > 0)
                    <div class="reco-grid">
                        @foreach($recommended as $animal)
                            @php
                                $wl = \App\Models\Wishlist::where('user_id', auth()->id())
                                    ->where('animal_id', $animal->id)
                                    ->exists();
                            @endphp

                            <div class="reco-card" onclick="openAnimalModal({{ $animal->id }})">
                                <div class="reco-img">
                                    @if($animal->photo)
                                        <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                                    @else
                                        {{ match(strtolower($animal->species)) {
                                            'kucing' => '🐱',
                                            'anjing' => '🐕',
                                            'kelinci' => '🐰',
                                            'burung' => '🦜',
                                            default => '🐾'
                                        } }}
                                    @endif

                                    <span class="reco-status-pill">✦ Tersedia</span>

                                    <form action="{{ route('wishlist.toggle', $animal->id) }}" method="POST"
                                          style="position:absolute;top:8px;right:8px;"
                                          onclick="event.stopPropagation()">
                                        @csrf
                                        <button class="reco-heart" type="submit">{{ $wl ? '❤️' : '🤍' }}</button>
                                    </form>
                                </div>

                                <div class="reco-body">
                                    <div class="reco-name">{{ $animal->name }}</div>

                                    <div class="reco-meta">
                                        {{ $animal->breed ?? $animal->species }} · {{ $animal->age }} thn
                                    </div>

                                    <div class="reco-tags">
                                        @foreach(array_slice((array)($animal->traits ?? []), 0, 2) as $trait)
                                            <span class="reco-tag">{{ $trait }}</span>
                                        @endforeach
                                    </div>

                                    <button class="reco-adopt-btn"
                                            onclick="event.stopPropagation(); openAnimalModal({{ $animal->id }})">
                                        Adopsi {{ $animal->name }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center; padding:24px; color:var(--muted); font-weight:700; font-size:.88rem;">
                        Belum ada hewan tersedia saat ini.
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>

<!-- ════ ANIMAL MODAL ════ -->
<div style="position:fixed;inset:0;background:rgba(30,12,0,.55);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);z-index:500;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .25s;" id="animalModal">
    <div id="modalContent" style="background:#fff;border-radius:24px;width:100%;max-width:860px;max-height:90vh;display:grid;grid-template-columns:340px 1fr;overflow:hidden;transform:translateY(24px) scale(.97);transition:transform .28s cubic-bezier(.34,1.56,.64,1);box-shadow:0 24px 64px rgba(0,0,0,.25);">
        <div style="display:flex;align-items:center;justify-content:center;min-height:300px;font-size:2rem;grid-column:1/-1;">🐾</div>
    </div>
</div>

<style>
.modal-open { opacity: 1 !important; pointer-events: all !important; }
.modal-open #modalContent { transform: translateY(0) scale(1) !important; }

.m-photo { position:relative; background:var(--warm); overflow:hidden; }
.m-photo img { width:100%; height:100%; object-fit:cover; display:block; }
.m-photo-ph { width:100%; height:100%; min-height:400px; display:flex; align-items:center; justify-content:center; font-size:7rem; }

.m-spill {
    position:absolute;
    top:14px;
    left:14px;
    font-size:.75rem;
    font-weight:800;
    padding:5px 14px;
    border-radius:50px;
}

.m-spill.available { background:#E8F5E9; color:#2E7D32; }
.m-spill.pending   { background:#FFF8E1; color:#F57F17; }
.m-spill.adopted   { background:#F3E5F5; color:#6A1B9A; }

.m-info {
    display:flex;
    flex-direction:column;
    overflow-y:auto;
    max-height:90vh;
}

.m-head {
    padding:28px 28px 18px;
    border-bottom:1.5px solid var(--warm);
    position:relative;
}

.m-close {
    position:absolute;
    top:18px;
    right:18px;
    width:32px;
    height:32px;
    border-radius:50%;
    background:var(--warm);
    border:none;
    cursor:pointer;
    font-size:1rem;
    color:var(--muted);
    display:flex;
    align-items:center;
    justify-content:center;
    transition:background .18s;
}

.m-close:hover {
    background:var(--orange);
    color:#fff;
}

.m-name {
    font-family:'Fredoka One',cursive;
    font-size:1.8rem;
    color:var(--brown);
    margin-bottom:4px;
}

.m-meta {
    font-size:.9rem;
    color:var(--muted);
    font-weight:600;
    margin-bottom:12px;
}

.m-traits {
    display:flex;
    flex-wrap:wrap;
    gap:7px;
}

.m-chip {
    font-size:.75rem;
    font-weight:800;
    padding:4px 12px;
    border-radius:50px;
    background:#FFF3E0;
    color:var(--orange);
    border:1.5px solid var(--orange2);
}

.m-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    padding:16px 28px;
    border-bottom:1.5px solid var(--warm);
}

.m-item-label {
    font-size:.72rem;
    font-weight:700;
    color:var(--muted);
    text-transform:uppercase;
    letter-spacing:.5px;
    margin-bottom:2px;
}

.m-item-val {
    font-size:.88rem;
    font-weight:800;
    color:var(--brown);
}

.m-desc {
    padding:16px 28px;
    flex:1;
}

.m-desc-title {
    font-family:'Fredoka One',cursive;
    font-size:.95rem;
    color:var(--brown);
    margin-bottom:8px;
}

.m-desc-text {
    font-size:.88rem;
    font-weight:600;
    color:var(--text);
    line-height:1.7;
}

.m-cta {
    padding:16px 28px 24px;
    border-top:1.5px solid var(--warm);
    display:flex;
    flex-direction:column;
    gap:10px;
}

.m-btn-adopt {
    display:block;
    text-align:center;
    background:var(--orange);
    color:#fff;
    font-family:'Nunito',sans-serif;
    font-weight:800;
    font-size:.95rem;
    padding:13px;
    border-radius:50px;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:background .2s;
    width:100%;
}

.m-btn-adopt:hover { background:var(--brown); }

.m-btn-wl {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    background:transparent;
    color:var(--brown2);
    font-family:'Nunito',sans-serif;
    font-weight:800;
    font-size:.88rem;
    padding:11px;
    border-radius:50px;
    border:2px solid var(--warm);
    cursor:pointer;
    transition:all .18s;
    width:100%;
}

.m-btn-wl:hover {
    border-color:var(--orange);
    color:var(--orange);
}

.m-btn-wl.wishlisted {
    border-color:#E91E63;
    color:#E91E63;
    background:#FFF0F5;
}

.m-btn-disabled {
    display:block;
    text-align:center;
    background:var(--warm);
    color:var(--muted);
    font-weight:800;
    font-size:.95rem;
    padding:13px;
    border-radius:50px;
    border:none;
    width:100%;
    cursor:not-allowed;
}

.m-login-box {
    text-align:center;
    background:var(--cream);
    border-radius:14px;
    padding:14px;
}

.m-login-box p {
    font-size:.82rem;
    font-weight:700;
    color:var(--muted);
    margin-bottom:8px;
}

.m-login-box a {
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:var(--orange);
    color:#fff;
    font-weight:800;
    font-size:.85rem;
    padding:8px 20px;
    border-radius:50px;
    text-decoration:none;
}

@media (max-width:700px) {
    #modalContent { grid-template-columns:1fr !important; }
    .m-photo { min-height:200px; max-height:200px; }
}
</style>

<script>
const _modal = document.getElementById('animalModal');
const _mc    = document.getElementById('modalContent');
const _CSRF  = document.querySelector('meta[name="csrf-token"]')?.content || '';

function openAnimalModal(id) {
    _mc.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;min-height:300px;font-size:2.5rem;grid-column:1/-1">🐾</div>';
    _modal.classList.add('modal-open');
    document.body.style.overflow = 'hidden';

    fetch(`/animals/${id}/modal`)
        .then(r => r.json())
        .then(a => _renderModal(a, id))
        .catch(() => {
            _mc.innerHTML = '<div style="padding:40px;text-align:center;color:var(--muted);grid-column:1/-1">Gagal memuat data.</div>';
        });
}

function closeAnimalModal() {
    _modal.classList.remove('modal-open');
    document.body.style.overflow = '';
}

_modal.addEventListener('click', e => {
    if (e.target === _modal) closeAnimalModal();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeAnimalModal();
});

function _renderModal(a, id) {
    const photo = a.photo
        ? `<img src="/storage/${a.photo}" alt="${a.name}">`
        : `<div class="m-photo-ph">${_emoji(a.species)}</div>`;

    const traits = (a.traits || []).map(t => `<span class="m-chip">${t}</span>`).join('');

    const vacc = {
        '1': 'Lengkap',
        '0': 'Belum',
        'partial': 'Sebagian'
    }[a.vaccinated] || '-';

    const steril = a.sterilized == 1
        ? '✓ Sudah'
        : a.sterilized == 0
            ? '✕ Belum'
            : '-';

    const statusLbl = {
        available: 'Tersedia',
        pending: 'Diproses',
        adopted: 'Diadopsi'
    }[a.status] || a.status;

    let cta = '';

    @auth
        if (a.status === 'available') {
            if (a.already_applied) {
                cta = `<button class="m-btn-disabled">✓ Sudah Mengajukan Adopsi</button>`;
            } else {
                const wlClass = a.wishlisted ? 'wishlisted' : '';
                const wlText  = a.wishlisted ? 'Tersimpan di Favorit' : 'Simpan ke Favorit';

                cta = `
                    <a href="/adoptions/create/${id}" class="m-btn-adopt">Adopsi ${a.name}</a>

                    <form action="/wishlist/${id}" method="POST">
                        <input type="hidden" name="_token" value="${_CSRF}">
                        <button type="submit" class="m-btn-wl ${wlClass}">${wlText}</button>
                    </form>
                `;
            }
        } else if (a.status === 'pending') {
            cta = `<button class="m-btn-disabled">⏳ Sedang Dalam Proses Adopsi</button>`;
        } else {
            cta = `<button class="m-btn-disabled">✓ Hewan Ini Sudah Diadopsi</button>`;
        }
    @else
        cta = `
            <div class="m-login-box">
                <p>Masuk untuk mengadopsi atau simpan ke favorit.</p>
                <a href="/login">Masuk Sekarang</a>
            </div>
        `;
    @endauth

    _mc.style.gridTemplateColumns = '340px 1fr';

    _mc.innerHTML = `
        <div class="m-photo">
            ${photo}
            <span class="m-spill ${a.status}">${statusLbl}</span>
        </div>

        <div class="m-info">
            <div class="m-head">
                <button class="m-close" onclick="closeAnimalModal()">✕</button>
                <div class="m-name">${a.name}</div>
                <div class="m-meta">${a.breed || a.species} • ${a.age} ${a.age_unit || 'tahun'} • ${_cap(a.gender)}</div>
                <div class="m-traits">${traits}</div>
            </div>

            <div class="m-grid">
                <div>
                    <div class="m-item-label">Jenis</div>
                    <div class="m-item-val">${_cap(a.species)}</div>
                </div>

                <div>
                    <div class="m-item-label">Ras</div>
                    <div class="m-item-val">${a.breed || '-'}</div>
                </div>

                <div>
                    <div class="m-item-label">Kelamin</div>
                    <div class="m-item-val">${_cap(a.gender)}</div>
                </div>

                <div>
                    <div class="m-item-label">Usia</div>
                    <div class="m-item-val">${a.age} ${a.age_unit || 'tahun'}</div>
                </div>

                <div>
                    <div class="m-item-label">Vaksinasi</div>
                    <div class="m-item-val">${vacc}</div>
                </div>

                <div>
                    <div class="m-item-label">Steril</div>
                    <div class="m-item-val">${steril}</div>
                </div>
            </div>

            <div class="m-desc">
                <div class="m-desc-title">📖 Tentang ${a.name}</div>
                <p class="m-desc-text">${a.description || '-'}</p>
            </div>

            <div class="m-cta">${cta}</div>
        </div>
    `;
}

function _emoji(s) {
    return {
        kucing: '🐱',
        anjing: '🐕',
        kelinci: '🐰',
        burung: '🦜'
    }[s?.toLowerCase()] || '🐾';
}

function _cap(s) {
    return s ? s.charAt(0).toUpperCase() + s.slice(1) : '-';
}
</script>

</body>
</html>