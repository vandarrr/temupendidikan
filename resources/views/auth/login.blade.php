
@php
    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');
    $siteDescription = $siteSettings->get(
        'site_description',
        'TemuPendidikan membantu Anda menemukan informasi sekolah dan perpustakaan.'
    );
    $siteFavicon = $siteSettings->get('site_favicon');
    $metaTitle = $siteSettings->get('meta_title', $siteName);
    $metaDescription = $siteSettings->get('meta_description', $siteDescription);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5146e5">

    <title>Masuk - {{ $siteName }}</title>

    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif

    @if ($siteFavicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #172033;
            font-family: "Segoe UI", Arial, sans-serif;
            background:
                radial-gradient(circle at 10% 10%, rgba(91,79,246,.08), transparent 28%),
                radial-gradient(circle at 90% 90%, rgba(59,130,246,.08), transparent 30%),
                #f8faff;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 25px 70px rgba(35,43,90,.12);
        }

        .login-info {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 55px;
            color: #fff;
            background: linear-gradient(145deg, #5146e5 0%, #6254ee 45%, #3568ed 100%);
        }

        .login-info::before, .login-info::after {
            position: absolute;
            content: "";
            border-radius: 50%;
            pointer-events: none;
        }
        .login-info::before {
            top: -120px; right: -120px;
            width: 320px; height: 320px;
            background: rgba(255,255,255,.08);
        }
        .login-info::after {
            bottom: -120px; left: -100px;
            width: 250px; height: 250px;
            background: rgba(255,255,255,.06);
        }

        .brand, .info-content, .info-footer { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 13px;
            background: rgba(255,255,255,.16);
            font-size: 22px;
            backdrop-filter: blur(10px);
        }
        .brand-name { font-size: 20px; font-weight: 800; }

        .info-content h1 {
            margin-bottom: 20px;
            font-size: 40px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.8px;
        }
        .info-content h1 span { color: #ddd9ff; }
        .info-content p {
            max-width: 420px;
            color: rgba(255,255,255,.86);
            font-size: 15px;
            line-height: 1.8;
        }
        .features { display: flex; flex-direction: column; gap: 15px; margin-top: 35px; }
        .feature { display: flex; align-items: center; gap: 13px; color: rgba(255,255,255,.94); font-size: 14px; line-height: 1.5; }
        .feature-icon {
            flex: 0 0 36px;
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px;
            background: rgba(255,255,255,.14);
            font-size: 16px;
        }
        .info-footer { color: rgba(255,255,255,.65); font-size: 12px; }

        .login-form-area {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 65px;
        }
        .login-form { width: 100%; max-width: 390px; }
        .mobile-brand { display: none; }
        .login-title { margin-bottom: 32px; }
        .login-title h2 { margin-bottom: 9px; color: #182033; font-size: 30px; font-weight: 800; letter-spacing: -.5px; }
        .login-title p { color: #7a8499; font-size: 14px; line-height: 1.7; }

        .error-message {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            color: #be123c;
            background: #fff1f2;
            font-size: 13px;
            line-height: 1.6;
        }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; color: #344054; font-size: 13px; font-weight: 700; }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            top: 50%; left: 15px;
            transform: translateY(-50%);
            color: #98a2b3;
            font-size: 16px;
            pointer-events: none;
        }
        .form-input {
            width: 100%; height: 52px;
            padding: 0 45px;
            border: 1px solid #e1e5ee;
            border-radius: 13px;
            outline: none;
            color: #172033;
            background: #fbfcff;
            font: inherit;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .form-input::placeholder { color: #a6adba; }
        .form-input:focus { border-color: #5a4ff0; background: #fff; box-shadow: 0 0 0 4px rgba(90,79,240,.09); }
        .password-toggle {
            position: absolute;
            top: 50%; right: 14px;
            transform: translateY(-50%);
            padding: 5px;
            border: 0;
            color: #8b95a7;
            background: transparent;
            cursor: pointer;
            font-size: 16px;
        }
        .password-toggle:focus-visible, a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 3px solid rgba(81,70,229,.25);
            outline-offset: 2px;
        }

        .form-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 4px 0 25px; }
        .remember { display: flex; align-items: center; gap: 8px; color: #667085; font-size: 13px; cursor: pointer; }
        .remember input { width: 15px; height: 15px; accent-color: #5146e5; }
        .forgot, .register-text a { color: #5146e5; font-size: 13px; font-weight: 700; text-decoration: none; }
        .forgot:hover, .register-text a:hover { text-decoration: underline; }
        .login-button {
            width: 100%; height: 52px;
            border: 0; border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, #5146e5, #3568ed);
            box-shadow: 0 10px 22px rgba(81,70,229,.22);
            font-size: 14px; font-weight: 700;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
        }
        .login-button:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(81,70,229,.28); }
        .login-button:active { transform: translateY(0); }
        .divider { display: flex; align-items: center; gap: 12px; margin: 27px 0; color: #a0a8b7; font-size: 12px; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e9ecf2; }
        .register-text { color: #7a8499; text-align: center; font-size: 13px; }
        .back-home { display: block; margin-top: 24px; color: #98a2b3; text-align: center; text-decoration: none; font-size: 12px; transition: color .2s; }
        .back-home:hover { color: #5146e5; }

        @media (max-width: 850px) {
            body { padding: 18px; }
            .login-wrapper { grid-template-columns: 1fr; max-width: 500px; min-height: auto; }
            .login-info { display: none; }
            .login-form-area { padding: 45px 35px; }
            .mobile-brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 35px; }
            .mobile-brand-icon {
                width: 42px; height: 42px;
                display: flex; align-items: center; justify-content: center;
                border-radius: 12px;
                color: #fff;
                background: linear-gradient(135deg, #5146e5, #3568ed);
                box-shadow: 0 8px 18px rgba(81,70,229,.2);
                font-size: 20px;
            }
            .mobile-brand-name { font-size: 19px; font-weight: 800; }
        }
        @media (max-width: 480px) {
            body { padding: 12px; }
            .login-wrapper { border-radius: 20px; }
            .login-form-area { padding: 35px 22px; }
            .login-title h2 { font-size: 26px; }
            .form-options { align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <main class="login-wrapper">
        <section class="login-info" aria-label="Informasi {{ $siteName }}">
            <div class="brand">
                <div class="brand-icon" aria-hidden="true">🎓</div>
                <div class="brand-name">{{ $siteName }}</div>
            </div>

            <div class="info-content">
                <h1>Temukan informasi pendidikan dan <span>perpustakaan.</span></h1>
                <p>{{ $siteDescription }}</p>

                <div class="features">
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">📍</div>
                        <span>Pencarian berdasarkan kota, kecamatan, dan kelurahan</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">🏫</div>
                        <span>Temukan SD, SMP, SMA, SMK, hingga perguruan tinggi</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">📚</div>
                        <span>Temukan perpustakaan beserta alamat dan informasi layanannya</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">🔎</div>
                        <span>Akses informasi pendidikan dan perpustakaan dengan mudah dan praktis</span>
                    </div>
                </div>
            </div>

            <div class="info-footer">
                © {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.
            </div>
        </section>

        <section class="login-form-area" aria-label="Formulir masuk">
            <div class="login-form">
                <div class="mobile-brand">
                    <div class="mobile-brand-icon" aria-hidden="true">🎓</div>
                    <div class="mobile-brand-name">{{ $siteName }}</div>
                </div>

                <div class="login-title">
                    <h2>Selamat Datang 👋</h2>
                    <p>Silakan masuk ke akun Anda untuk mulai menjelajahi informasi pendidikan.</p>
                </div>

                @if ($errors->any())
                    <div class="error-message" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>
                        <div class="input-wrapper">
                            <span class="input-icon" aria-hidden="true">✉</span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input"
                                value="{{ old('email') }}"
                                placeholder="Masukkan alamat email Anda"
                                autocomplete="email"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-wrapper">
                            <span class="input-icon" aria-hidden="true">🔒</span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="Masukkan kata sandi Anda"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword()"
                                id="passwordToggle"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >👁</button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="login-button">Masuk</button>
                </form>

                <div class="divider">atau</div>

                <div class="register-text">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>

                <a href="{{ url('/') }}" class="back-home">← Kembali ke Beranda</a>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('passwordToggle');
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            toggleButton.textContent = isHidden ? '🙈' : '👁';
            toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        }
    </script>
</body>
</html>
