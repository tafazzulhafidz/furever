<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Hewan — Furever</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--white);
            border-bottom: 2px solid var(--warm);
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
        }

        .logo {
            font-family: 'Fredoka One', cursive;
            font-size: 1.9rem;
            color: var(--orange);
            text-decoration: none;
        }
        .logo span { color: var(--brown); }

        nav ul { list-style: none; display: flex; gap: 2rem; align-items: center; }
        nav ul a {
            text-decoration: none;
            color: var(--brown2);
            font-weight: 700;
            font-size: 0.95rem;
            transition: color .2s;
        }
        nav ul a:hover, nav ul a.active { color: var(--orange); }

        .nav-cta {
            background: var(--orange);
            color: var(--white) !important;
            padding: 10px 22px;
            border-radius: 50px;
            font-weight: 800 !important;
            transition: background .2s !important;
        }
        .nav-cta:hover { background: var(--brown) !important; }

        /* ── PAGE HEADER ── */
        .page-header {
            background: var(--white);
            border-bottom: 2px solid var(--warm);
            padding: 40px 5% 32px;
        }

        .breadcrumb {
            font-size: 0.85rem;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 12px;
        }
        .breadcrumb a { color: var(--orange); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }

        .page-header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.4rem;
            color: var(--brown);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 1rem;
            font-weight: 600;
        }

        /* ── SEARCH BAR ── */
        .search-bar-wrap {
            background: var(--warm);
            padding: 20px 5%;
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-input-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid var(--white);
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text);
            background: var(--white);
            outline: none;
            transition: border-color .2s;
        }
        .search-input:focus { border-color: var(--orange); }
        .search-input::placeholder { color: var(--muted); }

        .sort-select {
            padding: 12px 20px;
            border: 2px solid var(--white);
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--brown2);
            background: var(--white);
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }
        .sort-select:focus { border-color: var(--orange); }

        .result-count {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--muted);
            white-space: nowrap;
        }
        .result-count strong { color: var(--orange); }

        /* ── LAYOUT ── */
        .page-body {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 0;
            min-height: calc(100vh - 68px);
        }

        /* ── SIDEBAR ── */
        .sidebar {
            background: var(--white);
            border-right: 2px solid var(--warm);
            padding: 28px 20px;
            position: sticky;
            top: 68px;
            height: calc(100vh - 68px);
            overflow-y: auto;
        }

        .sidebar-section { margin-bottom: 28px; }

        .sidebar-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--brown);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-chip-group { display: flex; flex-direction: column; gap: 6px; }

        .filter-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--brown2);
            background: transparent;
            border: 2px solid transparent;
            transition: all .18s;
            text-align: left;
        }

        .filter-chip:hover { background: var(--warm); border-color: var(--warm); }
        .filter-chip.active { background: #FFF3E0; border-color: var(--orange2); color: var(--orange); }

        .filter-chip .chip-icon { font-size: 1.2rem; }

        .chip-count {
            margin-left: auto;
            background: var(--warm);
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 50px;
        }

        .filter-chip.active .chip-count { background: var(--orange2); color: var(--white); }

        .range-group { display: flex; flex-direction: column; gap: 8px; }

        .range-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.83rem;
            font-weight: 700;
            color: var(--muted);
        }

        .range-input {
            -webkit-appearance: none;
            width: 100%;
            height: 5px;
            border-radius: 50px;
            background: var(--warm);
            outline: none;
        }
        .range-input::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px; height: 18px;
            border-radius: 50%;
            background: var(--orange);
            cursor: pointer;
        }

        .gender-group { display: flex; gap: 8px; }

        .gender-btn {
            flex: 1;
            padding: 8px;
            border-radius: 10px;
            border: 2px solid var(--warm);
            background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.85rem;
            color: var(--brown2);
            cursor: pointer;
            transition: all .18s;
            text-align: center;
        }
        .gender-btn:hover { border-color: var(--orange2); color: var(--orange); }
        .gender-btn.active { background: #FFF3E0; border-color: var(--orange); color: var(--orange); }

        .trait-group { display: flex; flex-wrap: wrap; gap: 7px; }

        .trait-tag {
            padding: 6px 13px;
            border-radius: 50px;
            border: 2px solid var(--warm);
            background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.78rem;
            color: var(--brown2);
            cursor: pointer;
            transition: all .18s;
        }
        .trait-tag:hover { border-color: var(--orange2); color: var(--orange); }
        .trait-tag.active { background: #FFF3E0; border-color: var(--orange); color: var(--orange); }

        .reset-btn {
            width: 100%;
            padding: 10px;
            border-radius: 50px;
            border: 2px solid var(--warm);
            background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.88rem;
            color: var(--muted);
            cursor: pointer;
            transition: all .2s;
            margin-top: 4px;
        }
        .reset-btn:hover { border-color: var(--orange); color: var(--orange); }

        /* ── MAIN CONTENT ── */
        .main-content { padding: 28px 32px; }

        /* View toggle */
        .view-toggle {
            display: flex;
            gap: 6px;
            margin-bottom: 20px;
            justify-content: flex-end;
        }

        .view-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 2px solid var(--warm);
            background: var(--white);
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .18s;
        }
        .view-btn.active { background: var(--orange); border-color: var(--orange); color: var(--white); }
        .view-btn:hover:not(.active) { border-color: var(--orange2); }

        /* ── ANIMAL GRID ── */
        .animals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .animals-grid.list-view {
            grid-template-columns: 1fr;
        }

        /* FIX 1: animal-card jadi flex column biar tinggi konsisten */
        .animal-card {
            background: var(--white);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 4px 18px var(--shadow);
            transition: transform .25s, box-shadow .25s;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            border: 2px solid transparent;
        }

        .animal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(123,63,26,.18);
            border-color: var(--orange2);
        }

        /* FIX 2: tambah flex-shrink: 0 biar gambar ga ikut menyusut */
        .animal-card-img {
            height: 170px;
            background: var(--warm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5.5rem;
            position: relative;
            flex-shrink: 0;
        }

        /* Real image support */
        .animal-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
        }

        .status-pill {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 50px;
        }
        .status-pill.available { background: #E8F5E9; color: #2E7D32; }
        .status-pill.pending   { background: #FFF8E1; color: #F57F17; }
        .status-pill.adopted   { background: #F3E5F5; color: #6A1B9A; }

        .wishlist-btn {
            position: absolute;
            top: 12px;
            left: 12px;
            width: 34px;
            height: 34px;
            background: rgba(255,255,255,.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            border: none;
            transition: transform .2s;
            z-index: 2;
        }
        .wishlist-btn:hover { transform: scale(1.2); }

        /* FIX 3: animal-card-body jadi flex column + flex:1 biar mengisi sisa tinggi card */
        .animal-card-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .animal-name {
            font-family: 'Fredoka One', cursive;
            font-size: 1.2rem;
            color: var(--brown);
            margin-bottom: 3px;
        }

        .animal-meta {
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* FIX 4: min-height biar card dengan 1-2 tag vs 3 tag tetap sama tinggi sebelum tombol */
        .animal-tags {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-bottom: 12px;
            min-height: 24px;
            align-content: flex-start;
        }

        .tag {
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 50px;
            background: var(--warm);
            color: var(--brown2);
        }

        /* FIX 5: margin-top: auto biar adopt-btn selalu nempel di bawah card */
        .adopt-btn {
            display: block;
            text-align: center;
            background: var(--orange);
            color: var(--white);
            font-weight: 800;
            font-size: 0.88rem;
            padding: 9px;
            border-radius: 50px;
            text-decoration: none;
            transition: background .2s;
            margin-top: auto;
        }
        .adopt-btn:hover { background: var(--brown); }
        .adopt-btn.disabled {
            background: var(--warm);
            color: var(--muted);
            pointer-events: none;
        }

        /* List view card */
        .animals-grid.list-view .animal-card {
            display: grid;
            grid-template-columns: 140px 1fr;
        }
        .animals-grid.list-view .animal-card-img {
            height: 100%;
            min-height: 140px;
            font-size: 4rem;
        }
        .animals-grid.list-view .animal-card-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 20px 24px;
        }
        .animals-grid.list-view .adopt-btn { max-width: 180px; margin-top: 12px; }

        /* ── EMPTY STATE ── */
        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state .empty-icon { font-size: 5rem; margin-bottom: 16px; }
        .empty-state h3 {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: var(--brown);
            margin-bottom: 8px;
        }
        .empty-state p { color: var(--muted); font-weight: 600; }

        /* ── PAGINATION ── */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 2.5rem;
            padding-bottom: 2rem;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--warm);
            background: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.9rem;
            color: var(--brown2);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .18s;
        }
        .page-btn:hover { border-color: var(--orange); color: var(--orange); }
        .page-btn.active { background: var(--orange); border-color: var(--orange); color: var(--white); }
        .page-btn.arrow { font-size: 1.1rem; }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .page-body { grid-template-columns: 1fr; }
            .sidebar {
                position: static;
                height: auto;
                border-right: none;
                border-bottom: 2px solid var(--warm);
                display: none;
            }
            .sidebar.open { display: block; }
        }

        @media (max-width: 768px) {
            nav ul { display: none; }
            .main-content { padding: 20px 16px; }
        }

        /* ── ACTIVE FILTERS BAR ── */
        .active-filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            align-items: center;
        }

        .active-filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FFF3E0;
            border: 1.5px solid var(--orange2);
            color: var(--orange);
            font-size: 0.8rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 50px;
        }

        .active-filter-tag button {
            background: none;
            border: none;
            color: var(--orange);
            cursor: pointer;
            font-size: 0.85rem;
            line-height: 1;
            padding: 0;
            font-weight: 900;
        }

        .filter-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--muted);
        }

        /* ── ANIMAL MODAL ── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(30, 12, 0, 0.55);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s;
        }

        .modal-backdrop.open {
            opacity: 1;
            pointer-events: all;
        }

        .animal-modal {
            background: var(--white);
            border-radius: 24px;
            width: 100%;
            max-width: 860px;
            max-height: 90vh;
            display: grid;
            grid-template-columns: 340px 1fr;
            overflow: hidden;
            transform: translateY(24px) scale(.97);
            transition: transform .28s cubic-bezier(.34,1.56,.64,1);
            box-shadow: 0 24px 64px rgba(0,0,0,.25);
        }

        .modal-backdrop.open .animal-modal {
            transform: translateY(0) scale(1);
        }

        /* Left — photo */
        .modal-photo {
            position: relative;
            background: var(--warm);
            overflow: hidden;
        }

        .modal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .modal-photo-placeholder {
            width: 100%;
            height: 100%;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 7rem;
        }

        .modal-status-pill {
            position: absolute;
            top: 14px;
            left: 14px;
            font-size: 0.75rem;
            font-weight: 800;
            padding: 5px 14px;
            border-radius: 50px;
        }
        .modal-status-pill.available { background: #E8F5E9; color: #2E7D32; }
        .modal-status-pill.pending   { background: #FFF8E1; color: #F57F17; }
        .modal-status-pill.adopted   { background: #F3E5F5; color: #6A1B9A; }

        /* Right — info */
        .modal-info {
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            max-height: 90vh;
        }

        .modal-info-header {
            padding: 28px 28px 18px;
            border-bottom: 1.5px solid var(--warm);
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 18px; right: 18px;
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--warm);
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            transition: background .18s, color .18s;
        }
        .modal-close:hover { background: var(--orange); color: var(--white); }

        .modal-animal-name {
            font-family: 'Fredoka One', cursive;
            font-size: 1.8rem;
            color: var(--brown);
            margin-bottom: 4px;
        }

        .modal-animal-meta {
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .modal-traits {
            display: flex; flex-wrap: wrap; gap: 7px;
        }

        .modal-trait-chip {
            font-size: 0.75rem; font-weight: 800;
            padding: 4px 12px; border-radius: 50px;
            background: #FFF3E0; color: var(--orange);
            border: 1.5px solid var(--orange2);
        }

        /* Detail grid */
        .modal-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            padding: 16px 28px;
            border-bottom: 1.5px solid var(--warm);
        }

        .modal-detail-item {
            padding: 7px 0;
        }

        .modal-detail-label {
            font-size: 0.72rem; font-weight: 700;
            color: var(--muted); text-transform: uppercase; letter-spacing: .5px;
            margin-bottom: 2px;
        }

        .modal-detail-val {
            font-size: 0.88rem; font-weight: 800;
            color: var(--brown);
        }

        /* Description */
        .modal-desc {
            padding: 16px 28px;
            flex: 1;
        }

        .modal-desc-title {
            font-family: 'Fredoka One', cursive;
            font-size: 0.95rem; color: var(--brown);
            margin-bottom: 8px;
            display: flex; align-items: center; gap: 6px;
        }

        .modal-desc-text {
            font-size: 0.88rem; font-weight: 600;
            color: var(--text); line-height: 1.7;
        }

        /* CTA */
        .modal-cta {
            padding: 16px 28px 24px;
            display: flex; flex-direction: column; gap: 10px;
            border-top: 1.5px solid var(--warm);
        }

        .modal-btn-adopt {
            display: block; text-align: center;
            background: var(--orange); color: var(--white);
            font-family: 'Nunito', sans-serif;
            font-weight: 800; font-size: 0.95rem;
            padding: 13px; border-radius: 50px;
            text-decoration: none; border: none; cursor: pointer;
            transition: background .2s;
            width: 100%;
        }
        .modal-btn-adopt:hover { background: var(--brown); }

        .modal-btn-wishlist {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            background: transparent; color: var(--brown2);
            font-family: 'Nunito', sans-serif;
            font-weight: 800; font-size: 0.88rem;
            padding: 11px; border-radius: 50px;
            border: 2px solid var(--warm);
            cursor: pointer; transition: all .18s; text-decoration: none;
            width: 100%;
        }
        .modal-btn-wishlist:hover { border-color: var(--orange); color: var(--orange); }
        .modal-btn-wishlist.wishlisted { border-color: #E91E63; color: #E91E63; background: #FFF0F5; }

        .modal-btn-disabled {
            display: block; text-align: center;
            background: var(--warm); color: var(--muted);
            font-weight: 800; font-size: 0.95rem;
            padding: 13px; border-radius: 50px;
            border: none; cursor: not-allowed; width: 100%;
        }

        .modal-login-cta {
            text-align: center;
            background: var(--cream);
            border-radius: 14px;
            padding: 14px;
        }
        .modal-login-cta p { font-size: 0.82rem; font-weight: 700; color: var(--muted); margin-bottom: 8px; }
        .modal-login-cta a {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--orange); color: var(--white);
            font-weight: 800; font-size: 0.85rem;
            padding: 8px 20px; border-radius: 50px;
            text-decoration: none;
        }

        /* Loader */
        .modal-loader {
            grid-column: 1 / -1;
            display: flex; align-items: center; justify-content: center;
            min-height: 300px;
            font-size: 2rem;
        }

        @media (max-width: 700px) {
            .animal-modal { grid-template-columns: 1fr; max-height: 95vh; }
            .modal-photo { min-height: 220px; max-height: 220px; }
        }
    </style>
</head>
<body>

<!-- ── NAV ── -->
<nav>
    <a href="{{ route('home') }}" class="logo">Fur<span>ever</span> 🐾</a>
    <ul>
        <li><a href="{{ route('animals.index') }}" class="active">Semua Hewan</a></li>
        <li><a href="{{ route('home') }}#how-it-works">Cara Adopsi</a></li>
        @auth
            <li><a href="{{ route('adoptions.history') }}">Riwayat Adopsi</a></li>
            @if(auth()->user()->is_admin)
                <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
            @endif
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" style="background:none;border:none;cursor:pointer;font-family:'Nunito',sans-serif;font-weight:700;font-size:.95rem;color:var(--brown2);">Keluar</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}" class="nav-cta">Daftar Gratis</a></li>
        @endauth
    </ul>
</nav>

<!-- ── PAGE HEADER ── -->
<div class="page-header">
    <div class="breadcrumb">
        @auth
            <a href="{{ route('user.dashboard') }}">Kembali ke Dashboard</a>
        @else
            <a href="{{ route('home') }}">🏠 Beranda</a> › Semua Hewan
        @endauth
    </div>
    <h1>Temukan Sahabatmu 🐾</h1>
    <p>{{ $animals->total() ?? count($animals) }} hewan menunggu untuk diadopsi — siapa yang akan kamu pilih?</p>
</div>

<!-- ── SEARCH BAR ── -->
<div class="search-bar-wrap">
    <div class="search-input-wrap">
        
        <input
            type="text"
            class="search-input"
            placeholder="Cari nama hewan, ras, atau sifat..."
            id="searchInput"
            value="{{ request('search') }}"
            oninput="liveSearch(this.value)"
        >
    </div>
    <select class="sort-select" onchange="updateSort(this.value)">
        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        <option value="name_az" {{ request('sort') == 'name_az' ? 'selected' : '' }}>Nama A–Z</option>
        <option value="name_za" {{ request('sort') == 'name_za' ? 'selected' : '' }}>Nama Z–A</option>
        <option value="age_young" {{ request('sort') == 'age_young' ? 'selected' : '' }}>Termuda</option>
        <option value="age_old" {{ request('sort') == 'age_old' ? 'selected' : '' }}>Tertua</option>
    </select>
    <span class="result-count">
        Menampilkan <strong id="count-display">{{ count($animals) }}</strong> hewan
    </span>
</div>

<!-- ── BODY ── -->
<div class="page-body">

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar" id="sidebar">

        <!-- Jenis Hewan -->
        <div class="sidebar-section">
            <div class="sidebar-title">Jenis Hewan</div>
            <div class="filter-chip-group" id="type-filter">
                <button class="filter-chip active" data-value="all" onclick="filterSpecies('all', this)">
                    <span class="chip-icon">✨</span> Semua
                    <span class="chip-count">{{ $counts['all'] ?? count($animals) }}</span>
                </button>
                <button class="filter-chip" data-value="kucing" onclick="filterSpecies('kucing', this)">
                    <span class="chip-icon">🐱</span> Kucing
                    <span class="chip-count">{{ $counts['kucing'] ?? 0 }}</span>
                </button>
                <button class="filter-chip" data-value="anjing" onclick="filterSpecies('anjing', this)">
                    <span class="chip-icon">🐶</span> Anjing
                    <span class="chip-count">{{ $counts['anjing'] ?? 0 }}</span>
                </button>
                <button class="filter-chip" data-value="kelinci" onclick="filterSpecies('kelinci', this)">
                    <span class="chip-icon">🐰</span> Kelinci
                    <span class="chip-count">{{ $counts['kelinci'] ?? 0 }}</span>
                </button>
                <button class="filter-chip" data-value="burung" onclick="filterSpecies('burung', this)">
                    <span class="chip-icon">🐦</span> Burung
                    <span class="chip-count">{{ $counts['burung'] ?? 0 }}</span>
                </button>
                
            </div>
        </div>

        <!-- Kelamin -->
        <div class="sidebar-section">
            <div class="sidebar-title">Kelamin</div>
            <div class="gender-group">
                <button class="gender-btn active" data-gender="all" onclick="filterGender('all', this)">Semua</button>
                <button class="gender-btn" data-gender="jantan" onclick="filterGender('jantan', this)">♂ Jantan</button>
                <button class="gender-btn" data-gender="betina" onclick="filterGender('betina', this)">♀ Betina</button>
            </div>
        </div>

        <!-- Usia -->
        <div class="sidebar-section">
            <div class="sidebar-title">Usia Maksimal</div>
            <div class="range-group">
                <div class="range-label">
                    <span>0 tahun</span>
                    <span id="age-val">Semua usia</span>
                </div>
                <input type="range" class="range-input" min="0" max="15" value="15"
                    oninput="filterAge(this.value)">
            </div>
        </div>

        <!-- Status -->
        <div class="sidebar-section">
            <div class="sidebar-title">Status</div>
            <div class="filter-chip-group">
                <button class="filter-chip active" data-status="all" onclick="filterStatus('all', this)">
                    <span class="chip-icon">✨</span> Semua Status
                </button>
                <button class="filter-chip" data-status="available" onclick="filterStatus('available', this)">
                    <span class="chip-icon">🟢</span> Tersedia
                </button>
                <button class="filter-chip" data-status="pending" onclick="filterStatus('pending', this)">
                    <span class="chip-icon">🟡</span> Proses Adopsi
                </button>
                <button class="filter-chip" data-status="adopted" onclick="filterStatus('adopted', this)">
                    <span class="chip-icon">🟣</span> Sudah Diadopsi
                </button>
            </div>
        </div>

        <!-- Sifat -->
        <div class="sidebar-section">
            <div class="sidebar-title">Sifat</div>
            <div class="trait-group">
                <button class="trait-tag" onclick="toggleTrait(this)">Jinak</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Playful</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Tenang</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Manja</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Aktif</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Suka Anak-anak</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Cocok di Apartemen</button>
                <button class="trait-tag" onclick="toggleTrait(this)">Low Maintenance</button>
            </div>
        </div>

        <button class="reset-btn" onclick="resetFilters()">↺ Reset Semua Filter</button>
    </aside>

    <!-- ── MAIN CONTENT ── -->
    <main class="main-content">

        <!-- Active filters display -->
        <div class="active-filters" id="active-filters" style="display:none">
            <span class="filter-label">Filter aktif:</span>
        </div>

        <!-- View toggle -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div style="font-size:.88rem; font-weight:700; color:var(--muted);">
                Klik hewan untuk lihat detail lengkap
            </div>
            <div class="view-toggle">
                <button class="view-btn active" id="grid-btn" onclick="setView('grid')" title="Grid view">⊞</button>
                <button class="view-btn" id="list-btn" onclick="setView('list')" title="List view">☰</button>
            </div>
        </div>

        <!-- Grid -->
        <div class="animals-grid" id="animals-grid">

            @forelse($animals as $animal)
            <div onclick="openAnimalModal({{ $animal->id }})" class="animal-card"
               style="cursor:pointer"
               data-species="{{ strtolower($animal->species) }}"
               data-gender="{{ strtolower($animal->gender) }}"
               data-age="{{ $animal->age ?? 0 }}"
               data-status="{{ $animal->status ?? 'available' }}"
               data-name="{{ strtolower($animal->name) }}"
               data-tags="{{ strtolower(implode(',', $animal->traits ?? [])) }}">
                <div class="animal-card-img">
                    @if($animal->photo)
                        <img src="{{ asset('storage/' . $animal->photo) }}" alt="{{ $animal->name }}">
                    @else
                        {{ match(strtolower($animal->species)) {
                            'kucing' => '🐱',
                            'anjing' => '🐕',
                            'kelinci' => '🐰',
                            'burung' => '🦜',
                            default => '🐾'
                        } }}
                    @endif
                    <span class="status-pill {{ $animal->status ?? 'available' }}">
                        {{ match($animal->status ?? 'available') {
                            'available' => 'Tersedia',
                            'pending'   => 'Diproses',
                            'adopted'   => 'Diadopsi',
                            default     => 'Tersedia'
                        } }}
                    </span>
                    <button class="wishlist-btn" onclick="toggleWishlist(event, {{ $animal->id }})" title="Simpan">🤍</button>
                </div>
                <div class="animal-card-body">
                    <div class="animal-name">{{ $animal->name }}</div>
                    <div class="animal-meta">{{ $animal->breed ?? $animal->species }} · {{ $animal->age ?? '?' }} thn · {{ ucfirst($animal->gender ?? '-') }}</div>
                    <div class="animal-tags">
                        @foreach(array_slice($animal->traits ?? [], 0, 3) as $trait)
                            <span class="tag">{{ $trait }}</span>
                        @endforeach
                    </div>
                    @if(($animal->status ?? 'available') === 'available')
                        <span class="adopt-btn">Adopsi {{ $animal->name }}</span>
                    @elseif($animal->status === 'pending')
                        <span class="adopt-btn disabled">Sedang Diproses</span>
                    @else
                        <span class="adopt-btn disabled">Sudah Diadopsi</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <h3>Hewan Tidak Ditemukan</h3>
                <p>Coba ubah filter atau kata kunci pencarianmu.</p>
            </div>
            @endforelse

        </div>

        <!-- Pagination -->
        @if(method_exists($animals, 'links'))
        <div class="pagination">
            {{-- Previous --}}
            @if($animals->onFirstPage())
                <button class="page-btn arrow" disabled style="opacity:.4">‹</button>
            @else
                <a href="{{ $animals->previousPageUrl() }}" class="page-btn arrow">‹</a>
            @endif

            {{-- Pages --}}
            @for($i = 1; $i <= $animals->lastPage(); $i++)
                @if($i == $animals->currentPage())
                    <button class="page-btn active">{{ $i }}</button>
                @elseif($i == 1 || $i == $animals->lastPage() || abs($i - $animals->currentPage()) <= 2)
                    <a href="{{ $animals->url($i) }}" class="page-btn">{{ $i }}</a>
                @elseif(abs($i - $animals->currentPage()) == 3)
                    <span style="color:var(--muted);padding:0 4px">…</span>
                @endif
            @endfor

            {{-- Next --}}
            @if($animals->hasMorePages())
                <a href="{{ $animals->nextPageUrl() }}" class="page-btn arrow">›</a>
            @else
                <button class="page-btn arrow" disabled style="opacity:.4">›</button>
            @endif
        </div>
        @endif

    </main>
</div>

<script>
    // ── State ──────────────────────────────
    let activeSpecies   = 'all';
    let activeGender = 'all';
    let activeStatus = 'all';
    let maxAge       = 15;
    let searchQuery  = '';
    let activeTraits = [];

    // ── Filter helpers ─────────────────────
    function getCards() {
        return document.querySelectorAll('.animal-card[data-species]');
    }

    function applyFilters() {
        const cards = getCards();
        let visible = 0;

        cards.forEach(card => {
            const type   = card.dataset.species;
            const gender = card.dataset.gender;
            const age    = parseInt(card.dataset.age) || 0;
            const status = card.dataset.status;
            const name   = card.dataset.name;
            const tags   = card.dataset.tags;

            const matchType   = activeSpecies   === 'all' || type   === activeSpecies;
            const matchGender = activeGender === 'all' || gender === activeGender;
            const matchStatus = activeStatus === 'all' || status === activeStatus;
            const matchAge    = age <= maxAge;
            const matchSearch = searchQuery === '' ||
                                name.includes(searchQuery.toLowerCase()) ||
                                tags.includes(searchQuery.toLowerCase()) ||
                                type.includes(searchQuery.toLowerCase());
            const matchTraits = activeTraits.length === 0 ||
                                activeTraits.every(t => tags.includes(t.toLowerCase()));

            const show = matchType && matchGender && matchStatus && matchAge && matchSearch && matchTraits;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('count-display').textContent = visible;
        updateActiveFiltersBar();
    }

    // ── Type ───────────────────────────────
    function filterSpecies(val, btn) {
        activeSpecies = val;
        document.querySelectorAll('#type-filter .filter-chip').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    // ── Gender ─────────────────────────────
    function filterGender(val, btn) {
        activeGender = val;
        document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    // ── Age ────────────────────────────────
    function filterAge(val) {
        maxAge = parseInt(val);
        document.getElementById('age-val').textContent =
            maxAge >= 15 ? 'Semua usia' : 'Maks. ' + maxAge + ' thn';
        applyFilters();
    }

    // ── Status ─────────────────────────────
    function filterStatus(val, btn) {
        activeStatus = val;
        document.querySelectorAll('[data-status].filter-chip').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    // ── Traits ─────────────────────────────
    function toggleTrait(btn) {
        const trait = btn.textContent.trim().toLowerCase();
        if (btn.classList.contains('active')) {
            btn.classList.remove('active');
            activeTraits = activeTraits.filter(t => t !== trait);
        } else {
            btn.classList.add('active');
            activeTraits.push(trait);
        }
        applyFilters();
    }

    // ── Search ─────────────────────────────
    function liveSearch(val) {
        searchQuery = val.trim().toLowerCase();
        applyFilters();
    }

    // ── Sort ───────────────────────────────
    function updateSort(val) {
        const url = new URL(window.location);
        url.searchParams.set('sort', val);
        window.location = url;
    }

    // ── Reset ──────────────────────────────
    function resetFilters() {
        activeSpecies = 'all'; activeGender = 'all'; activeStatus = 'all';
        maxAge = 15; searchQuery = ''; activeTraits = [];

        document.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
        document.querySelector('[data-value="all"]').classList.add('active');
        document.querySelector('[data-status="all"]').classList.add('active');
        document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('[data-gender="all"]').classList.add('active');
        document.querySelectorAll('.trait-tag').forEach(b => b.classList.remove('active'));
        document.querySelector('.range-input').value = 15;
        document.getElementById('age-val').textContent = 'Semua usia';
        document.getElementById('searchInput').value = '';
        applyFilters();
    }

    // ── Active filters bar ─────────────────
    function updateActiveFiltersBar() {
        const bar = document.getElementById('active-filters');
        const tags = [];
        if (activeSpecies   !== 'all') tags.push({ label: '🐾 ' + activeSpecies,   key: 'type' });
        if (activeGender !== 'all') tags.push({ label: '⚧ ' + activeGender,  key: 'gender' });
        if (activeStatus !== 'all') tags.push({ label: '✅ ' + activeStatus,  key: 'status' });
        if (maxAge < 15)            tags.push({ label: '🎂 maks ' + maxAge + ' thn', key: 'age' });
        activeTraits.forEach(t =>   tags.push({ label: '💛 ' + t,             key: 'trait:' + t }));

        if (tags.length === 0) { bar.style.display = 'none'; return; }
        bar.style.display = 'flex';
        bar.innerHTML = '<span class="filter-label">Filter aktif:</span>';
        tags.forEach(t => {
            const el = document.createElement('span');
            el.className = 'active-filter-tag';
            el.innerHTML = t.label + `<button onclick="removeFilter('${t.key}')">✕</button>`;
            bar.appendChild(el);
        });
    }

    function removeFilter(key) {
        if (key === 'type')   { activeSpecies = 'all';   document.querySelectorAll('#type-filter .filter-chip').forEach(b=>b.classList.remove('active')); document.querySelector('[data-value="all"]').classList.add('active'); }
        if (key === 'gender') { activeGender = 'all'; document.querySelectorAll('.gender-btn').forEach(b=>b.classList.remove('active')); document.querySelector('[data-gender="all"]').classList.add('active'); }
        if (key === 'status') { activeStatus = 'all'; document.querySelectorAll('[data-status].filter-chip').forEach(b=>b.classList.remove('active')); document.querySelector('[data-status="all"]').classList.add('active'); }
        if (key === 'age')    { maxAge = 15; document.querySelector('.range-input').value = 15; document.getElementById('age-val').textContent = 'Semua usia'; }
        if (key.startsWith('trait:')) {
            const t = key.replace('trait:', '');
            activeTraits = activeTraits.filter(x => x !== t);
            document.querySelectorAll('.trait-tag').forEach(b => { if (b.textContent.trim().toLowerCase() === t) b.classList.remove('active'); });
        }
        applyFilters();
    }

    // ── View toggle ────────────────────────
    function setView(v) {
        const grid = document.getElementById('animals-grid');
        if (v === 'list') {
            grid.classList.add('list-view');
            document.getElementById('list-btn').classList.add('active');
            document.getElementById('grid-btn').classList.remove('active');
        } else {
            grid.classList.remove('list-view');
            document.getElementById('grid-btn').classList.add('active');
            document.getElementById('list-btn').classList.remove('active');
        }
    }

    // ── Wishlist ───────────────────────────
    function toggleWishlist(e, id) {
        e.preventDefault();
        e.stopPropagation();
        const btn = e.currentTarget;
        const isActive = btn.textContent === '❤️';
        btn.textContent = isActive ? '🤍' : '❤️';
    }
</script>


<!-- ── ANIMAL MODAL ── -->
<div class="modal-backdrop" id="animalModal">
    <div class="animal-modal" id="modalContent">
        <div class="modal-loader" id="modalLoader">🐾</div>
    </div>
</div>

<script>
    const modal = document.getElementById('animalModal');
    const modalContent = document.getElementById('modalContent');
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function openAnimalModal(id) {
        // Reset & show loader
        modalContent.innerHTML = '<div class="modal-loader">🐾</div>';
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';

        // Fetch animal data
        fetch(`/animals/${id}/modal`)
            .then(r => r.json())
            .then(a => renderModal(a))
            .catch(() => {
                modalContent.innerHTML = '<div class="modal-loader">Gagal memuat data.</div>';
            });
    }

    function closeModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    // Close on backdrop click
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    // Close on ESC
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    function statusLabel(s) {
        return { available: '✦ Tersedia', pending: '⏳ Diproses', adopted: '✓ Diadopsi' }[s] || s;
    }

    function renderModal(a) {
        const photoHTML = a.photo
            ? `<img src="/storage/${a.photo}" alt="${a.name}">`
            : `<div class="modal-photo-placeholder">${speciesEmoji(a.species)}</div>`;

        const traitsHTML = (a.traits || []).map(t =>
            `<span class="modal-trait-chip">${t}</span>`
        ).join('');

        const vaccLabel = { '1': '✓ Lengkap', '0': '✕ Belum', 'partial': '⚠ Sebagian' }[a.vaccinated] || '-';
        const sterilLabel = a.sterilized == 1 ? '✓ Sudah' : a.sterilized == 0 ? '✕ Belum' : '-';

        // CTA buttons
        let ctaHTML = '';
        if (a.status === 'available') {
            @auth
            if (a.already_applied) {
                ctaHTML = `<button class="modal-btn-disabled">✓ Sudah Mengajukan Adopsi</button>`;
            } else {
                ctaHTML = `
                    <a href="/animals/${a.id}" class="modal-btn-adopt">Adopsi ${a.name}</a>
                    <form action="/wishlist/${a.id}" method="POST" id="wl-form-${a.id}">
                        <input type="hidden" name="_token" value="${CSRF}">
                        <button type="submit" class="modal-btn-wishlist ${a.wishlisted ? 'wishlisted' : ''}">
                            ${a.wishlisted ? '❤️ Tersimpan di Favorit' : '🤍 Simpan ke Favorit'}
                        </button>
                    </form>`;
            }
            @else
            ctaHTML = `
                <div class="modal-login-cta">
                    <p>Masuk untuk mengadopsi atau simpan ke favorit.</p>
                    <a href="/login">Masuk Sekarang</a>
                </div>`;
            @endauth
        } else if (a.status === 'pending') {
            ctaHTML = `<button class="modal-btn-disabled">⏳ Sedang Dalam Proses Adopsi</button>`;
        } else {
            ctaHTML = `<button class="modal-btn-disabled">✓ Hewan Ini Sudah Diadopsi</button>`;
        }

        modalContent.innerHTML = `
            <div class="modal-photo">
                ${photoHTML}
                <span class="modal-status-pill ${a.status}">${statusLabel(a.status)}</span>
            </div>
            <div class="modal-info">
                <div class="modal-info-header">
                    <button class="modal-close" onclick="closeModal()">✕</button>
                    <div class="modal-animal-name">${a.name}</div>
                    <div class="modal-animal-meta">${a.breed || a.species} • ${a.age} ${a.age_unit || 'tahun'} • ${capitalize(a.gender)}</div>
                    <div class="modal-traits">${traitsHTML}</div>
                </div>

                <div class="modal-detail-grid">
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Jenis</div>
                        <div class="modal-detail-val">${capitalize(a.species)}</div>
                    </div>
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Ras</div>
                        <div class="modal-detail-val">${a.breed || '-'}</div>
                    </div>
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Kelamin</div>
                        <div class="modal-detail-val">${capitalize(a.gender)}</div>
                    </div>
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Usia</div>
                        <div class="modal-detail-val">${a.age} ${a.age_unit || 'tahun'}</div>
                    </div>
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Vaksinasi</div>
                        <div class="modal-detail-val">${vaccLabel}</div>
                    </div>
                    <div class="modal-detail-item">
                        <div class="modal-detail-label">Steril</div>
                        <div class="modal-detail-val">${sterilLabel}</div>
                    </div>
                </div>

                <div class="modal-desc">
                    <div class="modal-desc-title">📖 Tentang ${a.name}</div>
                    <p class="modal-desc-text">${a.description || '-'}</p>
                </div>

                <div class="modal-cta">${ctaHTML}</div>
            </div>
        `;
    }

    function speciesEmoji(s) {
        return { kucing: '🐱', anjing: '🐕', kelinci: '🐰', burung: '🦜' }[s?.toLowerCase()] || '🐾';
    }

    function capitalize(s) {
        return s ? s.charAt(0).toUpperCase() + s.slice(1) : '-';
    }
</script>

</body>
</html>