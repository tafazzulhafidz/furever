<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengajuan Adopsi — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
        }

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
            --sb-width: 240px;
            --green:   #2E7D32;
            --green-bg:#E8F5E9;
            --yellow:  #F57F17;
            --yellow-bg:#FFF8E1;
            --red:     #C62828;
            --red-bg:  #FFEBEE;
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
            text-align: center;
        }

        .sb-logo a {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: var(--orange);
            text-decoration: none;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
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
            overflow: hidden;
        }

        .sb-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
            min-height: 100vh;
            padding: 36px 48px 60px;
            max-width: none;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.1rem;
            color: var(--brown);
            margin-bottom: 6px;
        }

        .page-header p {
            font-size: .92rem;
            font-weight: 600;
            color: var(--muted);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: .85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .alert.success {
            background: var(--green-bg);
            color: var(--green);
            border: 1px solid #A5D6A7;
        }

        .alert.error {
            background: var(--red-bg);
            color: var(--red);
            border: 1px solid #FFCDD2;
        }

        /* CARD ADOPSI */
        .adoption-card {
            background: var(--white);
            border: 1.5px solid var(--warm);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 28px;
            box-shadow: 0 12px 32px rgba(123,63,26,.06);
            max-width: 980px;
        }

        .adoption-inner {
            display: grid;
            grid-template-columns: 235px 1fr;
            gap: 26px;
            align-items: start;
        }

        .animal-photo {
            width: 100%;
            height: 255px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--warm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .animal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .animal-name {
            font-family: 'Fredoka One', cursive;
            font-size: 1.28rem;
            color: var(--brown);
            margin-bottom: 4px;
        }

        .animal-breed {
            font-size: .76rem;
            color: var(--muted);
            font-weight: 800;
        }

        .right-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 10px;
        }

        .step-heading {
            font-size: .66rem;
            font-weight: 900;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-top: 3px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 900;
            white-space: nowrap;
        }

        .pill.pending {
            background: var(--yellow-bg);
            color: var(--yellow);
        }

        .pill.approved {
            background: var(--green-bg);
            color: var(--green);
        }

        .pill.rejected {
            background: var(--red-bg);
            color: var(--red);
        }

        .timeline {
            margin-top: 9px;
        }

        .tl-item {
            display: grid;
            grid-template-columns: 38px 1fr;
            gap: 12px;
            position: relative;
        }

        .tl-item:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 18px;
            top: 36px;
            width: 2px;
            height: calc(100% - 6px);
            background: #E8DCC7;
            z-index: 0;
        }

        .tl-item.done:not(:last-child)::before {
            background: var(--orange);
        }

        .tl-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .82rem;
            font-weight: 900;
            border: 3px solid transparent;
            z-index: 2;
            position: relative;
        }

        .tl-dot.done {
            background: var(--orange);
            border-color: var(--orange);
            color: #fff;
        }

        .tl-dot.current {
            background: #fff;
            border-color: var(--orange);
            color: var(--orange);
        }

        .tl-dot.todo {
            background: #F5F1ED;
            border-color: #E6DED6;
            color: #BBAEA2;
        }

        .tl-content {
            padding: 2px 0 18px;
        }

        .tl-title {
            font-size: .85rem;
            line-height: 1.2;
            font-weight: 900;
            color: var(--brown);
            margin-bottom: 3px;
        }

        .tl-title.done,
        .tl-title.current {
            color: var(--orange);
        }

        .tl-title.todo {
            color: #A89584;
        }

        .tl-title.rejected {
            color: var(--red);
        }

        .tl-desc {
            font-size: .76rem;
            line-height: 1.45;
            color: var(--muted);
            font-weight: 700;
        }

        .tl-date {
            margin-top: 3px;
            font-size: .71rem;
            color: var(--brown2);
            font-weight: 900;
        }

        .right-footer {
            margin-top: 8px;
            padding-top: 18px;
            border-top: 1.5px solid var(--warm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .footer-date {
            font-size: .76rem;
            font-weight: 900;
            color: var(--brown2);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .footer-btns {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 999px;
            text-decoration: none;
            font-size: .78rem;
            font-weight: 900;
            transition: all .18s;
            white-space: nowrap;
        }

        .btn-sm.outline {
            background: #fff;
            color: var(--brown2);
            border: 1.8px solid var(--brown2);
        }

        .btn-sm.outline:hover {
            border-color: var(--orange);
            color: var(--orange);
            background: #FFF3E0;
        }

        .btn-sm.primary {
            background: var(--brown);
            color: #fff;
            border: 1.8px solid var(--brown);
        }

        .btn-sm.primary:hover {
            background: var(--text);
            border-color: var(--text);
        }

        /* EMPTY STATE BIAR NENGAH DAN GEDE */
        .empty-center-wrap {
            min-height: calc(100vh - 220px);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .empty-state {
            width: 100%;
            max-width: 950px;
            min-height: 340px;
            text-align: center;
            padding: 75px 45px;
            background: var(--white);
            border-radius: 24px;
            border: 1.5px solid var(--warm);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 30px rgba(123,63,26,.05);
        }

        .empty-icon {
            font-size: 4.5rem;
            margin-bottom: 18px;
        }

        .empty-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.85rem;
            color: var(--brown);
            margin-bottom: 12px;
        }

        .empty-desc {
            font-size: 1rem;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .empty-state .btn-sm.primary {
            padding: 13px 36px;
            font-size: .95rem;
        }

        .quote {
            text-align: center;
            font-size: .85rem;
            font-style: italic;
            color: #B8A89A;
            font-weight: 800;
            margin-top: 26px;
        }

        @media (max-width: 900px) {
            .main {
                padding: 24px 18px 40px;
            }

            .adoption-inner {
                grid-template-columns: 1fr;
            }

            .animal-photo {
                height: 230px;
            }

            .empty-state {
                min-height: 300px;
                padding: 55px 25px;
            }

            .empty-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sb-logo">
        <a href="{{ route('home') }}">Fur<span>ever</span></a>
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

        <a href="{{ route('animals.index') }}" class="sb-link">
            Semua Hewan
        </a>

        <a href="{{ route('adoptions.history') }}" class="sb-link active">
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
            <button type="submit">🚪 Keluar</button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="main">

    <div class="page-header">
        <h1>Status Pengajuan Adopsi</h1>
        <p>Pantau kemajuan proses adopsi sahabat bulu barumu di sini.</p>
    </div>

    @if(session('success'))
        <div class="alert success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">✕ {{ session('error') }}</div>
    @endif

    @forelse($adoptions as $adoption)
        @php
            $status = $adoption->status;
            $animal = $adoption->animal;
        @endphp

        <div class="adoption-card">
            <div class="adoption-inner">

                <div>
                    <div class="animal-photo">
                        @if($animal?->photo)
                            <img src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}">
                        @else
                            {{ match(strtolower($animal?->species ?? '')) {
                                'kucing' => '🐱',
                                'anjing' => '🐕',
                                'kelinci' => '🐰',
                                'burung' => '🦜',
                                default => '🐾'
                            } }}
                        @endif
                    </div>

                    <div class="animal-name">{{ $animal->name ?? '-' }}</div>
                    <div class="animal-breed">
                        {{ $animal->breed ?? $animal?->species ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="right-top">
                        <div class="step-heading">Langkah Selanjutnya:</div>

                        <span class="pill {{ $status }}">
                            {{ match($status) {
                                'pending'  => 'Dalam Review',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                default    => ucfirst($status)
                            } }}
                        </span>
                    </div>

                    <div class="timeline">

                        <div class="tl-item done">
                            <div class="tl-dot done">✓</div>
                            <div class="tl-content">
                                <div class="tl-title done">Formulir Terkirim</div>
                                <div class="tl-desc">Data Anda sedang masuk dalam antrean verifikasi.</div>
                                <div class="tl-date">{{ $adoption->created_at->format('d M Y') }}</div>
                            </div>
                        </div>

                        <div class="tl-item {{ $status !== 'pending' ? 'done' : '' }}">
                            <div class="tl-dot {{ $status === 'pending' ? 'current' : 'done' }}">
                                @if($status === 'pending')
                                    🔍
                                @else
                                    ✓
                                @endif
                            </div>

                            <div class="tl-content">
                                <div class="tl-title {{ $status === 'pending' ? 'current' : 'done' }}">
                                    Review Admin
                                </div>

                                <div class="tl-desc">
                                    Tim Furever akan mempelajari pengajuan Anda dalam 2–3 hari kerja.
                                </div>

                                @if($status !== 'pending')
                                    <div class="tl-date">{{ $adoption->updated_at->format('d M Y') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="tl-item">
                            <div class="tl-dot {{ $status === 'approved' ? 'done' : ($status === 'rejected' ? 'current' : 'todo') }}">
                                @if($status === 'approved')
                                    🚚
                                @elseif($status === 'rejected')
                                    🚫
                                @else
                                    🚚
                                @endif
                            </div>

                            <div class="tl-content">
                                @if($status === 'approved')
                                    <div class="tl-title done">Tahap Pengiriman</div>
                                    <div class="tl-desc">
                                        Selamat! Kami akan memproses pengiriman {{ $animal->name ?? 'hewan' }} ke rumah baru Anda.
                                    </div>
                                @elseif($status === 'rejected')
                                    <div class="tl-title rejected">Pengajuan Ditolak</div>
                                    <div class="tl-desc">
                                        Maaf, pengajuan ini tidak dapat dilanjutkan saat ini.
                                    </div>
                                @else
                                    <div class="tl-title todo">Tahap Pengiriman</div>
                                    <div class="tl-desc">
                                        Setelah disetujui, kami akan memproses pengiriman {{ $animal->name ?? 'hewan' }} ke rumah baru Anda.
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="right-footer">
                        <div class="footer-date">
                            Diajukan: {{ $adoption->created_at->format('d M Y') }}
                        </div>

                        <div class="footer-btns">
                            @if($status === 'approved')
    @if(!$adoption->shipment)
        <a href="{{ route('shipments.create', $adoption->id) }}" class="btn-sm primary">Atur Pengiriman</a>
    @else
        <a href="{{ route('shipments.payment', $adoption->shipment->id) }}" class="btn-sm primary">Lanjut Bayar</a>
    @endif
@endif

                            <a href="{{ route('animals.show', $adoption->animal_id) }}" class="btn-sm primary">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    @empty
        <div class="empty-center-wrap">
            <div class="empty-state">
                

                <div class="empty-title">Belum Ada Pengajuan</div>

                <div class="empty-desc">
                    Kamu belum pernah mengajukan adopsi.<br>
                    Yuk temukan sahabat bulu yang tepat!
                </div>

                <a href="{{ route('animals.index') }}" class="btn-sm primary">
                    Lihat Semua Hewan
                </a>
            </div>
        </div>
    @endforelse

    @if($adoptions->hasPages())
        <div style="margin-top:20px">
            {{ $adoptions->links() }}
        </div>
    @endif

    <div class="quote">
        "Satu keputusan Anda, satu kebahagiaan untuk selamanya."
    </div>

</div>

</body>
</html>