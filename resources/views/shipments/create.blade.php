<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman {{ $adoption->animal->name }} — Furever</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #FDF6ED;
            --warm: #F5ECD7;
            --orange: #E8742A;
            --orange2: #F59340;
            --brown: #7B3F1A;
            --brown2: #A0522D;
            --text: #3D1F0A;
            --muted: #9C7455;
            --white: #FFFFFF;
            --sb-width: 240px;
            --border: #EDEDED;
            --green: #2E7D32;
            --green-bg: #E8F5E9;
            --red: #C62828;
            --red-bg: #FFEBEE;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sb-width);
            background: var(--white);
            border-right: 2px solid var(--warm);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            overflow-y: auto;
        }

        .sb-logo {
            padding: 22px 20px 16px;
            border-bottom: 1.5px solid var(--warm);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sb-logo a {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: var(--orange);
            text-decoration: none;
        }

        .sb-logo a span {
            color: var(--brown);
        }

        .sb-profile {
            padding: 18px 20px;
            border-bottom: 1.5px solid var(--warm);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
        }

        .sb-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--orange);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fredoka One', cursive;
            font-size: 1.5rem;
            border: 3px solid var(--warm);
        }

        .sb-user-name {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--brown);
        }

        .sb-user-email {
            font-size: 0.72rem;
            color: var(--muted);
            font-weight: 600;
        }

        .sb-nav {
            flex: 1;
            padding: 10px 0;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            transition: all .18s;
            border-left: 3px solid transparent;
        }

        .sb-link:hover {
            background: var(--warm);
            color: var(--orange);
        }

        .sb-link.active {
            background: #FFF3E0;
            border-left-color: var(--orange);
            color: var(--orange);
        }

        .sb-bottom {
            padding: 14px 20px;
            border-top: 1.5px solid var(--warm);
        }

        .sb-bottom form button {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--muted);
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px 0;
            width: 100%;
        }

        .sb-bottom form button:hover {
            color: var(--orange);
        }

        /* MAIN */
        .main {
            margin-left: var(--sb-width);
            flex: 1;
            padding: 36px 40px 60px;
            max-width: 900px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 1.8rem;
            color: var(--brown);
            margin-bottom: 4px;
        }

        .page-header p {
            font-size: .9rem;
            font-weight: 600;
            color: var(--muted);
        }

        /* STEPS */
        .steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 32px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step-dot {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: .85rem;
        }

        .step-dot.active {
            background: var(--orange);
            color: white;
        }

        .step-dot.done {
            background: var(--green);
            color: white;
        }

        .step-dot.todo {
            background: #E8E8E8;
            color: var(--muted);
        }

        .step-label {
            font-size: .78rem;
            font-weight: 800;
            color: var(--muted);
        }

        .step-label.active {
            color: var(--orange);
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: #E8E8E8;
            margin: 0 8px;
        }

        .step-line.done {
            background: var(--green);
        }

        /* LAYOUT */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        /* CARD */
        .card {
            background: var(--white);
            border-radius: 18px;
            border: 1.5px solid var(--warm);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .card-head {
            padding: 18px 22px 14px;
            border-bottom: 1.5px solid var(--warm);
        }

        .card-head h3 {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--text);
        }

        .card-body {
            padding: 22px;
        }

        .card-foot {
            padding: 14px 22px;
            border-top: 1.5px solid var(--warm);
        }

        /* FORM */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: .78rem;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--warm);
            border-radius: 10px;
            font-family: 'Nunito', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            color: var(--text);
            outline: none;
            transition: border-color .2s;
            background: #FAFAFA;
        }

        .form-control:focus {
            border-color: var(--orange2);
            background: var(--white);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .city-selected {
            font-size: .75rem;
            font-weight: 800;
            color: var(--green);
            margin-top: 6px;
            display: none;
        }

        .city-hint {
            font-size: .72rem;
            color: var(--muted);
            font-weight: 700;
            margin-top: 5px;
            line-height: 1.4;
        }

        /* KURIR */
        .courier-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        .courier-card {
            border: 2px solid var(--warm);
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;
            cursor: pointer;
            transition: all .18s;
            background: #fff;
        }

        .courier-card:hover {
            border-color: var(--orange2);
        }

        .courier-card.selected {
            border-color: var(--orange);
            background: #FFF3E0;
        }

        .courier-card.disabled {
            opacity: .45;
            cursor: not-allowed;
            background: #FAFAFA;
        }

        .courier-card input {
            display: none;
        }

        .courier-name {
            font-weight: 800;
            font-size: .82rem;
            color: var(--brown);
        }

        .courier-warning {
            font-size: .82rem;
            font-weight: 700;
            color: var(--muted);
            padding: 12px;
            background: var(--cream);
            border-radius: 10px;
            text-align: center;
        }

        /* SERVICE LIST */
        .service-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .service-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border: 1.5px solid var(--warm);
            border-radius: 10px;
            cursor: pointer;
            transition: all .18s;
            background: #fff;
        }

        .service-item:hover {
            border-color: var(--orange2);
        }

        .service-item.selected {
            border-color: var(--orange);
            background: #FFF3E0;
        }

        .service-item input {
            display: none;
        }

        .service-name {
            font-weight: 800;
            font-size: .85rem;
            color: var(--text);
        }

        .service-desc {
            font-size: .72rem;
            color: var(--muted);
            font-weight: 600;
            margin-top: 2px;
        }

        .service-price {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--orange);
        }

        .service-etd {
            font-size: .72rem;
            color: var(--muted);
            font-weight: 700;
            text-align: right;
        }

        .loading {
            text-align: center;
            padding: 20px;
            font-size: .85rem;
            font-weight: 700;
            color: var(--muted);
        }

        /* ANIMAL MINI */
        .animal-mini {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 14px;
            background: var(--cream);
            border-radius: 12px;
            margin-bottom: 14px;
        }

        .animal-mini-photo {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            object-fit: cover;
            background: var(--warm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            overflow: hidden;
            flex-shrink: 0;
        }

        .animal-mini-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .animal-mini-name {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--brown);
        }

        .animal-mini-meta {
            font-size: .75rem;
            color: var(--muted);
            font-weight: 600;
        }

        /* SUMMARY */
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--warm);
            font-size: .85rem;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 700;
            color: var(--muted);
        }

        .summary-val {
            font-weight: 800;
            color: var(--text);
            text-align: right;
        }

        .summary-total {
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem;
            color: var(--orange);
        }

        /* BUTTON */
        .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px;
            background: var(--orange);
            color: white;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: .95rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-primary:hover {
            background: var(--brown);
        }

        .btn-primary:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: .85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
        }

        .alert.error {
            background: var(--red-bg);
            color: var(--red);
            border: 1px solid #FFCDD2;
        }

        @media (max-width: 860px) {
            .main {
                max-width: none;
                padding: 28px 20px 50px;
            }

            .two-col {
                grid-template-columns: 1fr;
            }

            .courier-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="sb-logo">
        <a href="{{ route('home') }}">Fur<span>ever</span>🐾</a>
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
        <a href="{{ route('animals.index') }}" class="sb-link">Semua Hewan</a>
        <a href="{{ route('adoptions.history') }}" class="sb-link active">Riwayat Adopsi</a>
        <a href="{{ route('wishlist.index') }}" class="sb-link">Hewan Favorit</a>
        <a href="{{ route('user.settings') }}" class="sb-link">Pengaturan</a>
    </nav>

    <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Keluar</button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="page-header">
        <h1>Pengaturan Pengiriman</h1>
        <p>Lengkapi data pengiriman untuk adopsi <strong>{{ $adoption->animal->name }}</strong></p>
    </div>

    <div class="steps">
        <div class="step">
            <div class="step-dot done">✓</div>
            <div class="step-label done">Adopsi Disetujui</div>
        </div>

        <div class="step-line done"></div>

        <div class="step">
            <div class="step-dot active">2</div>
            <div class="step-label active">Atur Pengiriman</div>
        </div>

        <div class="step-line"></div>

        <div class="step">
            <div class="step-dot todo">3</div>
            <div class="step-label">Pembayaran</div>
        </div>

        <div class="step-line"></div>

        <div class="step">
            <div class="step-dot todo">4</div>
            <div class="step-label">Selesai</div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert error">✕ {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            ✕
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('shipments.store', $adoption->id) }}" method="POST" id="shipForm">
        @csrf

        <input type="hidden" name="recipient_city_id" id="city_id_hidden" value="{{ old('recipient_city_id') }}">
        <input type="hidden" name="recipient_city" id="city_name_hidden" value="{{ old('recipient_city') }}">
        <input type="hidden" name="recipient_province" id="province_hidden" value="{{ old('recipient_province') }}">

        <input type="hidden" name="courier" id="courier_hidden" value="{{ old('courier') }}">
        <input type="hidden" name="courier_service" id="service_hidden" value="{{ old('courier_service') }}">
        <input type="hidden" name="courier_service_name" id="service_name_hidden" value="{{ old('courier_service_name') }}">
        <input type="hidden" name="shipping_cost" id="cost_hidden" value="{{ old('shipping_cost') }}">
        <input type="hidden" name="estimated_days" id="etd_hidden" value="{{ old('estimated_days') }}">

        <div class="two-col">
            <div>

                <div class="card">
                    <div class="card-head">
                        <h3>Alamat Pengiriman</h3>
                    </div>

                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Penerima *</label>
                                <input
                                    type="text"
                                    name="recipient_name"
                                    class="form-control"
                                    value="{{ old('recipient_name', auth()->user()->name) }}"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>No. Telepon *</label>
                                <input
                                    type="tel"
                                    name="recipient_phone"
                                    class="form-control"
                                    placeholder="08xx-xxxx-xxxx"
                                    value="{{ old('recipient_phone', auth()->user()->phone ?? '') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat Lengkap *</label>
                            <textarea
                                name="recipient_address"
                                class="form-control"
                                rows="2"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"
                                required
                            >{{ old('recipient_address', auth()->user()->address ?? '') }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Provinsi *</label>
                                <select id="provinceSelect" class="form-control" required>
                                    <option value="">Pilih Provinsi</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Kota / Kabupaten *</label>
                                <select id="citySelect" class="form-control" required disabled>
                                    <option value="">Pilih provinsi dulu</option>
                                </select>

                                <div class="city-selected" id="citySelected">
                                    <span id="citySelectedText"></span>
                                </div>

                                <div class="city-hint">
                                    
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Kode Pos</label>
                            <input
                                type="text"
                                name="recipient_postal_code"
                                class="form-control"
                                placeholder="12345"
                                value="{{ old('recipient_postal_code') }}"
                            >
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <h3>Pilih Kurir</h3>
                    </div>

                    <div class="card-body">
                        <div class="courier-grid">
                            @foreach(['jne' => 'JNE', 'j&t' => 'J&T', 'pos' => 'POS', 'tiki' => 'TIKI'] as $val => $label)
                                <label class="courier-card disabled" data-courier="{{ $val }}">
                                    <input type="radio" name="_courier_ui" value="{{ $val }}">
                                    <div class="courier-name">{{ $label }}</div>
                                </label>
                            @endforeach
                        </div>

                        <div id="serviceWrap" style="display:none">
                            <div style="font-size:.78rem;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">
                                Pilih Layanan
                            </div>

                            <div class="service-list" id="serviceList">
                                <div class="loading">Memuat layanan...</div>
                            </div>
                        </div>

                        <div id="noCityWarn" class="courier-warning">
                            ⚠ Pilih kota tujuan dulu sebelum memilih kurir
                        </div>
                    </div>
                </div>

            </div>

            <div>
                <div class="card">
                    <div class="card-head">
                        <h3>Detail Adopsi</h3>
                    </div>

                    <div class="card-body">
                        <div class="animal-mini">
                            <div class="animal-mini-photo">
                                @if($adoption->animal->photo)
                                    <img src="{{ asset('storage/'.$adoption->animal->photo) }}" alt="{{ $adoption->animal->name }}">
                                @else
                                    🐾
                                @endif
                            </div>

                            <div>
                                <div class="animal-mini-name">{{ $adoption->animal->name }}</div>
                                <div class="animal-mini-meta">{{ $adoption->animal->breed ?? $adoption->animal->species }}</div>
                            </div>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Asal Pengiriman</span>
                            <span class="summary-val">Tangerang</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Tujuan</span>
                            <span class="summary-val" id="sum-city">—</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Kurir</span>
                            <span class="summary-val" id="sum-courier">—</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Estimasi</span>
                            <span class="summary-val" id="sum-etd">—</span>
                        </div>

                        <div class="summary-row" style="padding-top:12px">
                            <span class="summary-label">Ongkos Kirim</span>
                            <span class="summary-total" id="sum-cost">Rp —</span>
                        </div>
                    </div>

                    <div class="card-foot">
                        <button type="submit" class="btn-primary" id="submitBtn" disabled>
                            Lanjut ke Pembayaran
                        </button>
                    </div>
                </div>

                <div style="font-size:.75rem;font-weight:600;color:var(--muted);text-align:center;line-height:1.6;padding:0 4px">
                    Biaya pengiriman akan dikonfirmasi sebelum pembayaran. Hewan akan dikirim setelah pembayaran terverifikasi.
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    let selectedCityId = document.getElementById('city_id_hidden').value || null;
    let selectedCourier = document.getElementById('courier_hidden').value || null;

    const provinceSelect = document.getElementById('provinceSelect');
    const citySelect = document.getElementById('citySelect');

    const citySelected = document.getElementById('citySelected');
    const citySelectedText = document.getElementById('citySelectedText');

    const noCityWarn = document.getElementById('noCityWarn');
    const serviceWrap = document.getElementById('serviceWrap');
    const serviceList = document.getElementById('serviceList');
    const submitBtn = document.getElementById('submitBtn');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    /*
        ID kota di bawah ini mengikuti ID RajaOngkir lama.
        Kalau API kamu beda provider, tinggal sesuaikan id kota di sini.
    */
    const CITY_DATA = {
        "DKI Jakarta": [
            { id: "151", name: "Kota Jakarta Barat" },
            { id: "152", name: "Kota Jakarta Pusat" },
            { id: "153", name: "Kota Jakarta Selatan" },
            { id: "154", name: "Kota Jakarta Timur" },
            { id: "155", name: "Kota Jakarta Utara" }
        ],

        "Banten": [
            { id: "455", name: "Kabupaten Tangerang" },
            { id: "456", name: "Kota Tangerang" },
            { id: "457", name: "Kota Tangerang Selatan" },
            { id: "402", name: "Kota Serang" },
            { id: "106", name: "Kota Cilegon" }
        ],

        "Jawa Barat": [
            { id: "23", name: "Kota Bandung" },
            { id: "22", name: "Kabupaten Bandung" },
            { id: "54", name: "Kota Bekasi" },
            { id: "55", name: "Kabupaten Bekasi" },
            { id: "78", name: "Kota Bogor" },
            { id: "79", name: "Kabupaten Bogor" },
            { id: "115", name: "Kota Depok" },
            { id: "211", name: "Kota Cimahi" },
            { id: "108", name: "Kota Cirebon" },
            { id: "469", name: "Kota Sukabumi" }
        ],

        "Jawa Tengah": [
            { id: "399", name: "Kota Semarang" },
            { id: "398", name: "Kabupaten Semarang" },
            { id: "445", name: "Kota Surakarta" },
            { id: "344", name: "Kota Pekalongan" },
            { id: "472", name: "Kota Tegal" }
        ],

        "DI Yogyakarta": [
            { id: "501", name: "Kota Yogyakarta" },
            { id: "39", name: "Kabupaten Bantul" },
            { id: "135", name: "Kabupaten Gunung Kidul" },
            { id: "210", name: "Kabupaten Kulon Progo" },
            { id: "419", name: "Kabupaten Sleman" }
        ],

        "Jawa Timur": [
            { id: "444", name: "Kota Surabaya" },
            { id: "256", name: "Kota Malang" },
            { id: "255", name: "Kabupaten Malang" },
            { id: "409", name: "Kabupaten Sidoarjo" },
            { id: "178", name: "Kabupaten Gresik" },
            { id: "247", name: "Kabupaten Lumajang" }
        ],

        "Bali": [
            { id: "114", name: "Kota Denpasar" },
            { id: "17", name: "Kabupaten Badung" },
            { id: "94", name: "Kabupaten Gianyar" },
            { id: "32", name: "Kabupaten Bangli" }
        ],

        "Sumatera Utara": [
            { id: "278", name: "Kota Medan" },
            { id: "288", name: "Kota Pematang Siantar" },
            { id: "293", name: "Kota Sibolga" }
        ],

        "Sulawesi Selatan": [
            { id: "254", name: "Kota Makassar" },
            { id: "328", name: "Kota Parepare" },
            { id: "333", name: "Kota Palopo" }
        ]
    };

    document.addEventListener('DOMContentLoaded', function () {
        loadProvinceDropdown();
        initCourierButtons();
        restoreOldValue();
        checkSubmit();
    });

    function loadProvinceDropdown() {
        Object.keys(CITY_DATA).forEach(province => {
            const option = document.createElement('option');
            option.value = province;
            option.textContent = province;
            provinceSelect.appendChild(option);
        });
    }

    function restoreOldValue() {
        const oldCityId = document.getElementById('city_id_hidden').value;
        const oldCityName = document.getElementById('city_name_hidden').value;
        const oldProvince = document.getElementById('province_hidden').value;

        if (oldProvince && CITY_DATA[oldProvince]) {
            provinceSelect.value = oldProvince;
            loadCityDropdown(oldProvince);

            if (oldCityId) {
                citySelect.value = oldCityId;
                selectedCityId = oldCityId;

                citySelected.style.display = 'block';
                citySelectedText.textContent = `${oldCityName}, ${oldProvince}`;

                document.getElementById('sum-city').textContent = oldCityName;

                enableCouriers();
            }
        } else {
            disableCouriers();
        }
    }

    provinceSelect.addEventListener('change', function () {
        const province = this.value;

        resetCityAndShipping();

        if (!province) {
            citySelect.disabled = true;
            citySelect.innerHTML = `<option value="">Pilih provinsi dulu</option>`;
            return;
        }

        loadCityDropdown(province);
    });

    function loadCityDropdown(province) {
        citySelect.disabled = false;
        citySelect.innerHTML = `<option value="">Pilih Kota / Kabupaten</option>`;

        CITY_DATA[province].forEach(city => {
            const option = document.createElement('option');
            option.value = city.id;
            option.textContent = city.name;
            option.dataset.name = city.name;
            option.dataset.province = province;
            citySelect.appendChild(option);
        });
    }

    citySelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];

        if (!this.value) {
            resetCityAndShipping(false);
            return;
        }

        selectCity({
            id: this.value,
            name: selectedOption.dataset.name,
            province: selectedOption.dataset.province
        });
    });

    function selectCity(city) {
        selectedCityId = city.id;

        document.getElementById('city_id_hidden').value = city.id;
        document.getElementById('city_name_hidden').value = city.name;
        document.getElementById('province_hidden').value = city.province;

        citySelected.style.display = 'block';
        citySelectedText.textContent = `${city.name}, ${city.province}`;

        document.getElementById('sum-city').textContent = city.name;

        enableCouriers();
        resetCourierAndService();
        checkSubmit();
    }

    function resetCityAndShipping(resetProvince = true) {
        selectedCityId = null;

        document.getElementById('city_id_hidden').value = '';
        document.getElementById('city_name_hidden').value = '';
        document.getElementById('province_hidden').value = resetProvince ? '' : provinceSelect.value;

        citySelected.style.display = 'none';
        citySelectedText.textContent = '';

        document.getElementById('sum-city').textContent = '—';

        disableCouriers();
        resetCourierAndService();
        checkSubmit();
    }

    function initCourierButtons() {
        document.querySelectorAll('.courier-card').forEach(card => {
            card.addEventListener('click', function () {
                if (this.classList.contains('disabled')) {
                    alert('Pilih kota tujuan dulu!');
                    return;
                }

                selectCourier(this.dataset.courier, this);
            });
        });
    }

    function enableCouriers() {
        document.querySelectorAll('.courier-card').forEach(card => {
            card.classList.remove('disabled');
        });

        noCityWarn.style.display = 'none';
    }

    function disableCouriers() {
        document.querySelectorAll('.courier-card').forEach(card => {
            card.classList.add('disabled');
            card.classList.remove('selected');
        });

        noCityWarn.style.display = 'block';
        serviceWrap.style.display = 'none';
    }

    function resetCourierAndService() {
        selectedCourier = null;

        document.querySelectorAll('.courier-card').forEach(card => {
            card.classList.remove('selected');
        });

        document.getElementById('courier_hidden').value = '';
        document.getElementById('service_hidden').value = '';
        document.getElementById('service_name_hidden').value = '';
        document.getElementById('cost_hidden').value = '';
        document.getElementById('etd_hidden').value = '';

        document.getElementById('sum-courier').textContent = '—';
        document.getElementById('sum-cost').textContent = 'Rp —';
        document.getElementById('sum-etd').textContent = '—';

        serviceWrap.style.display = 'none';
        serviceList.innerHTML = '';
    }

    function selectCourier(courier, element) {
        if (!selectedCityId) {
            alert('Pilih kota tujuan dulu!');
            return;
        }

        selectedCourier = courier;

        document.querySelectorAll('.courier-card').forEach(card => {
            card.classList.remove('selected');
        });

        element.classList.add('selected');

        document.getElementById('courier_hidden').value = courier;

        document.getElementById('service_hidden').value = '';
        document.getElementById('service_name_hidden').value = '';
        document.getElementById('cost_hidden').value = '';
        document.getElementById('etd_hidden').value = '';

        document.getElementById('sum-courier').textContent = courier.toUpperCase();
        document.getElementById('sum-cost').textContent = 'Rp —';
        document.getElementById('sum-etd').textContent = '—';

        serviceWrap.style.display = 'block';
        serviceList.innerHTML = `<div class="loading">Memuat layanan...</div>`;

        checkSubmit();
        checkOngkir(courier);
    }

    function checkOngkir(courier) {
        fetch('{{ route("shipments.check-ongkir") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                destination: selectedCityId,
                recipient_city_id: selectedCityId,
                courier: courier
            })
        })
        .then(response => response.json())
        .then(data => {
            const costs = normalizeCosts(data);

            if (!costs.length) {
                serviceList.innerHTML = `<div class="loading">Tidak ada layanan tersedia untuk kurir ini</div>`;
                return;
            }

            serviceList.innerHTML = '';

            costs.forEach(service => {
                const item = document.createElement('label');
                item.className = 'service-item';

                item.innerHTML = `
                    <input type="radio" name="_service_ui" value="${escapeHtml(service.service)}">

                    <div>
                        <div class="service-name">${escapeHtml(service.service)}</div>
                        <div class="service-desc">${escapeHtml(service.description)}</div>
                    </div>

                    <div style="text-align:right">
                        <div class="service-price">Rp ${Number(service.cost).toLocaleString('id-ID')}</div>
                        <div class="service-etd">Est. ${escapeHtml(service.etdText)}</div>
                    </div>
                `;

                item.addEventListener('click', function () {
                    selectService(service, this);
                });

                serviceList.appendChild(item);
            });
        })
        .catch(() => {
            serviceList.innerHTML = `<div class="loading" style="color:var(--red)">Gagal memuat layanan. Coba lagi.</div>`;
        });
    }

    function normalizeCosts(data) {
        let rawCosts = [];

        if (Array.isArray(data.costs)) {
            rawCosts = data.costs;
        } else if (Array.isArray(data.data)) {
            rawCosts = data.data;
        } else if (
            data.rajaongkir &&
            data.rajaongkir.results &&
            data.rajaongkir.results[0] &&
            Array.isArray(data.rajaongkir.results[0].costs)
        ) {
            rawCosts = data.rajaongkir.results[0].costs;
        } else if (
            data.results &&
            data.results[0] &&
            Array.isArray(data.results[0].costs)
        ) {
            rawCosts = data.results[0].costs;
        }

        return rawCosts.map(c => {
            const firstCost = Array.isArray(c.cost) ? c.cost[0] : c;
            const value = firstCost.value || firstCost.cost || c.value || 0;
            const etd = firstCost.etd || c.etd || '2';

            return {
                service: c.service || c.code || '-',
                description: c.description || c.name || c.service || '-',
                cost: Number(value),
                etd: parseInt(String(etd).replace(/\D/g, '')) || 2,
                etdText: etd ? `${etd} hari` : '2 hari'
            };
        }).filter(c => c.cost > 0);
    }

    function selectService(service, element) {
        document.querySelectorAll('.service-item').forEach(item => {
            item.classList.remove('selected');
        });

        element.classList.add('selected');

        document.getElementById('service_hidden').value = service.service;
        document.getElementById('service_name_hidden').value = service.description;
        document.getElementById('cost_hidden').value = service.cost;
        document.getElementById('etd_hidden').value = service.etd;

        document.getElementById('sum-cost').textContent = 'Rp ' + Number(service.cost).toLocaleString('id-ID');
        document.getElementById('sum-courier').textContent = selectedCourier.toUpperCase() + ' ' + service.service;
        document.getElementById('sum-etd').textContent = service.etd + ' hari';

        checkSubmit();
    }

    function checkSubmit() {
        const ok =
            document.getElementById('city_id_hidden').value &&
            document.getElementById('courier_hidden').value &&
            document.getElementById('service_hidden').value &&
            document.getElementById('cost_hidden').value;

        submitBtn.disabled = !ok;
    }

    function escapeHtml(text) {
        return String(text ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>

</body>
</html>