<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pengiriman — Furever</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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
            --green: #2E7D32;
            --green-bg: #E8F5E9;
            --red: #C62828;
            --red-bg: #FFEBEE;
            --yellow: #F57F17;
            --yellow-bg: #FFF8E1;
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
            max-width: 820px;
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

        .step-dot.done {
            background: var(--green);
            color: white;
        }

        .step-dot.active {
            background: var(--orange);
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

        .step-label.done {
            color: var(--green);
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-head h3 {
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            color: var(--text);
        }

        .card-body {
            padding: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 10px 0;
            border-bottom: 1px solid var(--warm);
            font-size: .88rem;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 700;
            color: var(--muted);
            flex-shrink: 0;
        }

        .summary-val {
            font-weight: 800;
            color: var(--text);
            text-align: right;
        }

        .summary-address {
            max-width: 62%;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .summary-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 22px;
            background: #FFF3E0;
            border-top: 2px solid var(--warm);
        }

        .summary-total-label {
            font-weight: 800;
            font-size: .9rem;
            color: var(--brown);
        }

        .summary-total-val {
            font-family: 'Fredoka One', cursive;
            font-size: 1.5rem;
            color: var(--orange);
        }

        /* BADGE */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .75rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 50px;
            white-space: nowrap;
        }

        .status-badge.pending {
            background: var(--yellow-bg);
            color: var(--yellow);
        }

        .status-badge.paid {
            background: var(--green-bg);
            color: var(--green);
        }

        .status-badge.failed {
            background: var(--red-bg);
            color: var(--red);
        }

        .status-badge.expired {
            background: #F3E5F5;
            color: #6A1B9A;
        }

        /* BUTTONS */
        .btn-pay {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px;
            background: var(--orange);
            color: white;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: background .2s;
            margin-bottom: 12px;
            text-decoration: none;
        }

        .btn-pay:hover {
            background: var(--brown);
        }

        .btn-pay.disabled {
            opacity: .55;
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px;
            background: transparent;
            color: var(--brown2);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: .88rem;
            border: 2px solid var(--warm);
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            transition: all .18s;
        }

        .btn-secondary:hover {
            border-color: var(--orange);
            color: var(--orange);
        }

        .btn-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* PAID */
        .paid-wrap {
            text-align: center;
            padding: 32px 20px;
        }

        .paid-icon {
            font-size: 3.5rem;
            margin-bottom: 12px;
        }

        .paid-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: var(--green);
            margin-bottom: 8px;
        }

        .paid-desc {
            font-size: .88rem;
            font-weight: 600;
            color: var(--muted);
            line-height: 1.7;
        }

        .info-box {
            background: var(--yellow-bg);
            border: 1px solid #FFE082;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: .82rem;
            font-weight: 700;
            color: var(--yellow);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.5;
        }

        .error-box {
            background: var(--red-bg);
            border: 1px solid #FFCDD2;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: .82rem;
            font-weight: 700;
            color: var(--red);
            margin-bottom: 16px;
            line-height: 1.5;
        }

        #countdown {
            font-family: 'Fredoka One', cursive;
            font-size: 1.1rem;
            color: var(--red);
        }

        @media (max-width: 860px) {
            .main {
                max-width: none;
                padding: 28px 20px 50px;
            }

            .steps {
                overflow-x: auto;
                padding-bottom: 6px;
            }

            .step-label {
                white-space: nowrap;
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
        <h1>Pembayaran Ongkos Kirim</h1>
        <p>
            Selesaikan pembayaran untuk memproses pengiriman
            <strong>{{ $shipment->adoption->animal->name }}</strong>
        </p>
    </div>

    <div class="steps">
        <div class="step">
            <div class="step-dot done">✓</div>
            <div class="step-label done">Adopsi Disetujui</div>
        </div>

        <div class="step-line done"></div>

        <div class="step">
            <div class="step-dot done">✓</div>
            <div class="step-label done">Atur Pengiriman</div>
        </div>

        <div class="step-line done"></div>

        <div class="step">
            <div class="step-dot active">3</div>
            <div class="step-label active">Pembayaran</div>
        </div>

        <div class="step-line"></div>

        <div class="step">
            <div class="step-dot todo">4</div>
            <div class="step-label">Selesai</div>
        </div>
    </div>

    @if($shipment->payment_status === 'paid')
        <div class="card">
            <div class="card-body">
                <div class="paid-wrap">
                   

                    <div class="paid-title">Pembayaran Berhasil!</div>

                    <div class="paid-desc">
                        Pembayaran ongkos kirim sebesar
                        <strong>Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</strong>
                        telah diterima.<br>

                        Tim kami sedang memproses pengiriman
                        <strong>{{ $shipment->adoption->animal->name }}</strong>
                        ke alamat Anda.<br><br>

                        Kurir:
                        <strong>{{ strtoupper($shipment->courier) }} {{ $shipment->courier_service }}</strong><br>

                        Estimasi tiba:
                        <strong>{{ $shipment->estimated_days }} hari kerja</strong>
                    </div>

                    <div style="margin-top:24px">
                        <a href="{{ route('adoptions.history') }}" class="btn-secondary">
                            Lihat Riwayat Adopsi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else

        @if($shipment->payment_expired_at && now()->gt($shipment->payment_expired_at))
            <div class="info-box">
                ⚠ Waktu pembayaran telah habis. Hubungi admin untuk membuat ulang order.
            </div>
        @else

            <div class="card">
                <div class="card-head">
                    <h3>Ringkasan Pesanan</h3>

                    <span class="status-badge {{ $shipment->payment_status }}">
                        {{ match($shipment->payment_status) {
                            'pending' => 'Menunggu Pembayaran',
                            'paid' => 'Lunas',
                            'failed' => 'Gagal',
                            'expired' => 'Kedaluwarsa',
                            default => ucfirst($shipment->payment_status)
                        } }}
                    </span>
                </div>

                <div class="card-body">
                    <div class="summary-row">
                        <span class="summary-label">Hewan</span>
                        <span class="summary-val">{{ $shipment->adoption->animal->name }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Penerima</span>
                        <span class="summary-val">{{ $shipment->recipient_name }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Alamat</span>
                        <span class="summary-val summary-address">
                            {{ $shipment->recipient_address }},
                            {{ $shipment->recipient_city }},
                            {{ $shipment->recipient_province }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Kurir</span>
                        <span class="summary-val">
                            {{ strtoupper($shipment->courier) }}
                            {{ $shipment->courier_service }}
                            ({{ $shipment->courier_service_name }})
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Estimasi</span>
                        <span class="summary-val">{{ $shipment->estimated_days }} hari kerja</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Order ID</span>
                        <span class="summary-val">{{ $shipment->midtrans_order_id }}</span>
                    </div>
                </div>

                <div class="summary-total-row">
                    <span class="summary-total-label">Total Pembayaran</span>
                    <span class="summary-total-val">
                        Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if($shipment->payment_expired_at)
                <div class="info-box">
                    ⏱ Selesaikan pembayaran sebelum:
                    <strong>{{ $shipment->payment_expired_at->format('d M Y H:i') }}</strong>
                    &nbsp;|&nbsp;
                    Sisa waktu: <span id="countdown"></span>
                </div>
            @endif

            @if(empty($shipment->payment_url))
                <div class="error-box">
                    Link pembayaran belum tersedia. Hapus data shipment ini lalu buat ulang pengiriman,
                    atau pastikan transaksi Midtrans berhasil dibuat di controller.
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="btn-row">
                        @if(!empty($shipment->payment_url))
                            <a href="{{ $shipment->payment_url }}" class="btn-pay" id="payBtn">
                                Bayar Sekarang — Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}
                            </a>
                        @else
                            <a href="#" class="btn-pay disabled">
                                Link Pembayaran Tidak Tersedia
                            </a>
                        @endif

                        <button type="button" class="btn-secondary" onclick="checkPaymentStatus()">
                            Cek Status Pembayaran
                        </button>

                        <a href="{{ route('adoptions.history') }}" class="btn-secondary">
                            Bayar Nanti
                        </a>
                    </div>
                </div>
            </div>

        @endif
    @endif
</div>

<script>
    function checkPaymentStatus() {
        fetch('{{ route("shipments.check-status", $shipment->id) }}')
            .then(response => response.json())
            .then(data => {
                if (data.payment_status === 'paid') {
                    window.location.reload();
                } else {
                    alert('Status pembayaran saat ini: ' + data.payment_status);
                }
            })
            .catch(() => {
                alert('Gagal mengecek status pembayaran.');
            });
    }

    @if($shipment->payment_expired_at && $shipment->payment_status !== 'paid')
        const expiredAt = new Date('{{ $shipment->payment_expired_at->toIso8601String() }}');

        function updateCountdown() {
            const countdownEl = document.getElementById('countdown');

            if (!countdownEl) return;

            const now = new Date();
            const diff = expiredAt - now;

            if (diff <= 0) {
                countdownEl.textContent = 'Kedaluwarsa';
                return;
            }

            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);

            countdownEl.textContent =
                `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    @endif
</script>

</body>
</html>