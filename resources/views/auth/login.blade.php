<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Furever</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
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
            --error:   #D32F2F;
            --error-bg:#FFEBEE;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: stretch;
        }

        /* ── LEFT PANEL — full image ── */
        .left-panel {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        /* Gambar utama — ganti src dengan foto hewan lo */
        .left-panel-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            position: absolute;
            inset: 0;
        }

        /* Overlay gelap biar logo tetap terbaca */
        .left-panel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(61,31,10,.6) 0%,
                rgba(61,31,10,.1) 50%,
                rgba(61,31,10,.7) 100%
            );
            z-index: 1;
        }

        /* Logo di atas foto */
        .panel-logo {
            position: absolute;
            top: 36px;
            left: 40px;
            z-index: 2;
            font-family: 'Fredoka One', cursive;
            font-size: 2.4rem;
            color: var(--orange2);
            text-decoration: none;
        }

        .panel-logo span { color: var(--white); }

        /* Quote di bawah foto */
        .panel-quote {
            position: absolute;
            bottom: 40px;
            left: 40px;
            right: 40px;
            z-index: 2;
        }

        .panel-quote p {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: var(--white);
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .panel-quote span {
            font-size: 0.85rem;
            font-weight: 700;
            color: rgba(255,255,255,.65);
        }

        /* Placeholder coklat kalau belum ada gambar */
        .left-panel-placeholder {
            width: 100%;
            height: 100%;
            min-height: 100vh;
            background: var(--brown);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: absolute;
            inset: 0;
        }

        .left-panel-placeholder .ph-icon { font-size: 5rem; opacity: .25; }

        .left-panel-placeholder p {
            font-size: 0.82rem;
            font-weight: 700;
            color: rgba(255,255,255,.3);
            text-align: center;
            max-width: 180px;
            line-height: 1.5;
        }

        /* ── RIGHT PANEL (form) ── */
        .right-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 48px;
            overflow-y: auto;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
        }

        .form-header {
            margin-bottom: 36px;
        }

        .form-header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.2rem;
            color: var(--brown);
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .form-header p {
            color: var(--muted);
            font-size: 0.95rem;
            font-weight: 600;
        }

        .form-header p a {
            color: var(--orange);
            text-decoration: none;
            font-weight: 800;
        }

        .form-header p a:hover { text-decoration: underline; }

        /* Validation errors */
        .error-box {
            background: var(--error-bg);
            border: 1.5px solid #FFCDD2;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }

        .error-box ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .error-box ul li {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--error);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .error-box ul li::before { content: '✕'; font-size: 0.8rem; }

        /* Session status */
        .status-box {
            background: #E8F5E9;
            border: 1.5px solid #C8E6C9;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 0.88rem;
            font-weight: 700;
            color: #2E7D32;
        }

        /* Form groups */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--brown);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            pointer-events: none;
            opacity: .6;
        }

        .form-input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border: 2px solid var(--warm);
            border-radius: 14px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(232,116,42,.1);
        }

        .form-input.error { border-color: var(--error); }

        .form-input::placeholder { color: var(--muted); font-weight: 600; }

        .field-error {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--error);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Remember + forgot row */
        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--brown2);
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 2px solid var(--warm);
            appearance: none;
            cursor: pointer;
            transition: all .18s;
            position: relative;
            background: var(--white);
        }

        .remember-checkbox:checked {
            background: var(--orange);
            border-color: var(--orange);
        }

        .remember-checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.7rem;
            font-weight: 900;
        }

        .forgot-link {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--orange);
            text-decoration: none;
            transition: color .2s;
        }

        .forgot-link:hover { color: var(--brown); text-decoration: underline; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: background .2s, transform .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: var(--brown);
            transform: translateY(-1px);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1.5px;
            background: var(--warm);
        }

        /* Back home link */
        .back-home {
            text-align: center;
            margin-top: 24px;
        }

        .back-home a {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color .2s;
        }

        .back-home a:hover { color: var(--orange); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 40px 24px; }
        }

        @media (max-width: 480px) {
            .right-panel { padding: 32px 20px; }
        }
    </style>
</head>
<body>

    <!-- ── LEFT PANEL — image ── -->
    <div class="left-panel">

        <img src="{{ asset('build/assets/images/dawg.jpg') }}"
     alt="Hewan Furever"
     class="left-panel-img">

        

        {{-- Overlay & konten tetap tampil di atas foto --}}
        <div class="left-panel-overlay"></div>

        <a href="{{ route('home') }}" class="panel-logo">Fur<span>ever</span> </a>

        <div class="panel-quote">
            <p>Setiap hewan<br>berhak dicintai</p>
            <span>Platform adopsi hewan terpercaya di Indonesia</span>
        </div>

    </div>

    <!-- ── RIGHT PANEL (form) ── -->
    <div class="right-panel">
        <div class="form-box">

            <div class="form-header">
                <h1>Selamat Datang<br>Kembali !</h1>
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="status-box">✓ {{ session('status') }}</div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉️</span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                            placeholder="Masukan alamat emailmu"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                            placeholder="Masukkan kata sandimu"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" class="remember-checkbox" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit">
                    Masuk ke Furever
                </button>
            </form>

            <div class="back-home">
                <a href="{{ route('home') }}">Kembali ke Beranda</a>
            </div>

        </div>
    </div>

</body>
</html>