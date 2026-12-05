
@php
    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');
    $siteTagline = $siteSettings->get('site_tagline', 'Direktori Informasi Pendidikan');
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

    <title>Daftar Akun - {{ $siteName }}</title>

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
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #172033;
            background:
                radial-gradient(circle at 10% 10%, rgba(91,79,246,.08), transparent 28%),
                radial-gradient(circle at 90% 90%, rgba(59,130,246,.08), transparent 30%),
                #f8faff;
        }

        .register-wrapper {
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

        .register-info {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px;
            color: #fff;
            background: linear-gradient(145deg, #5146e5 0%, #6254ee 45%, #3568ed 100%);
        }

        .register-info::before,
        .register-info::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            pointer-events: none;
        }
        .register-info::before { width: 320px; height: 320px; top: -120px; right: -120px; }
        .register-info::after { width: 250px; height: 250px; bottom: -120px; left: -100px; }

        .brand, .mobile-brand { display: flex; align-items: center; gap: 12px; }
        .brand { position: relative; z-index: 1; }
        .brand-icon, .mobile-brand-icon {
            width: 45px; height: 45px; flex: 0 0 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 13px; font-size: 22px;
        }
        .brand-icon { background: rgba(255,255,255,.16); backdrop-filter: blur(10px); }
        .brand-name, .mobile-brand-name { font-size: 20px; font-weight: 800; }
        .brand-name span { color: #d8d5ff; }

        .info-content { position: relative; z-index: 1; }
        .info-content h1 {
            margin-bottom: 20px;
            font-size: 40px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.8px;
        }
        .info-content h1 span { color: #ddd9ff; }
        .info-content > p {
            max-width: 430px;
            color: rgba(255,255,255,.84);
            font-size: 15px;
            line-height: 1.8;
        }

        .features { display: flex; flex-direction: column; gap: 15px; margin-top: 30px; }
        .feature { display: flex; align-items: center; gap: 13px; color: rgba(255,255,255,.94); font-size: 14px; line-height: 1.5; }
        .feature-icon {
            width: 36px; height: 36px; flex: 0 0 36px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px; background: rgba(255,255,255,.14); font-size: 17px;
        }
        .info-footer { position: relative; z-index: 1; color: rgba(255,255,255,.65); font-size: 12px; }

        .register-form-area { display: flex; align-items: center; justify-content: center; padding: 45px 65px; }
        .register-form { width: 100%; max-width: 390px; }
        .mobile-brand { display: none; }
        .register-title { margin-bottom: 25px; }
        .register-title h2 { margin-bottom: 9px; color: #182033; font-size: 31px; font-weight: 800; }
        .register-title p { color: #7a8499; font-size: 14px; line-height: 1.65; }

        .error-message {
            margin-bottom: 17px;
            padding: 12px 14px;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            background: #fff1f2;
            color: #be123c;
            font-size: 12px;
            line-height: 1.6;
        }
        .error-message ul { margin-left: 17px; }
        .error-message li + li { margin-top: 3px; }

        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 8px; color: #344054; font-size: 13px; font-weight: 700; }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; top: 50%; left: 15px; transform: translateY(-50%);
            color: #98a2b3; font-size: 16px; pointer-events: none;
        }
        .form-input {
            width: 100%; height: 50px;
            padding: 0 45px;
            border: 1px solid #e1e5ee;
            border-radius: 13px;
            outline: none;
            background: #fbfcff;
            color: #172033;
            font: inherit;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .form-input::placeholder { color: #a6adba; }
        .form-input:focus { border-color: #5a4ff0; background: #fff; box-shadow: 0 0 0 4px rgba(90,79,240,.09); }
        .password-toggle {
            position: absolute; top: 50%; right: 13px; transform: translateY(-50%);
            padding: 5px; border: 0; background: transparent; color: #7b8496;
            cursor: pointer; font-size: 16px;
        }
        .password-toggle:focus-visible, a:focus-visible, button:focus-visible { outline: 3px solid rgba(81,70,229,.35); outline-offset: 3px; }
        .password-info { margin-top: 7px; color: #98a2b3; font-size: 11px; line-height: 1.5; }

        .register-button {
            width: 100%; min-height: 52px; margin-top: 7px;
            border: 0; border-radius: 13px;
            background: linear-gradient(135deg, #5146e5, #3568ed);
            box-shadow: 0 10px 22px rgba(81,70,229,.22);
            color: #fff; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: transform .2s, box-shadow .2s;
        }
        .register-button:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(81,70,229,.28); }
        .register-button:active { transform: translateY(0); }
        .divider { display: flex; align-items: center; gap: 12px; margin: 23px 0; color: #a0a8b7; font-size: 12px; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e9ecf2; }
        .login-text { color: #7a8499; text-align: center; font-size: 13px; }
        .login-text a { color: #5146e5; font-weight: 700; text-decoration: none; }
        .login-text a:hover { text-decoration: underline; }
        .back-home { display: block; margin-top: 21px; color: #98a2b3; text-align: center; text-decoration: none; font-size: 12px; transition: color .2s; }
        .back-home:hover { color: #5146e5; }

        @media (max-width: 850px) {
            .register-wrapper { grid-template-columns: 1fr; max-width: 500px; min-height: auto; }
            .register-info { display: none; }
            .register-form-area { padding: 40px 35px; }
            .mobile-brand { display: flex; justify-content: center; margin-bottom: 28px; }
            .mobile-brand-icon {
                background: linear-gradient(135deg, #5146e5, #3568ed);
                color: #fff; box-shadow: 0 8px 18px rgba(81,70,229,.2);
            }
            .mobile-brand-name { font-size: 19px; }
            .mobile-brand-name span { color: #5146e5; }
        }
        @media (max-width: 480px) {
            body { padding: 12px; }
            .register-wrapper { border-radius: 20px; }
            .register-form-area { padding: 30px 22px; }
            .register-title h2 { font-size: 27px; }
            .register-title { margin-bottom: 23px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <main class="register-wrapper">

        {{-- Informasi Website --}}
        <section class="register-info" aria-label="Informasi {{ $siteName }}">
            <div class="brand">
                <div class="brand-icon" aria-hidden="true">🎓</div>
                <div class="brand-name">{{ $siteName }}</div>
            </div>

            <div class="info-content">
                <h1>Mulai perjalanan<br><span>pendidikan Anda.</span></h1>
                <p>{{ $siteDescription }}</p>

                <div class="features">
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">📍</div>
                        <span>Temukan informasi berdasarkan kota, kecamatan, dan kelurahan</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">🏫</div>
                        <span>Jelajahi informasi SD, SMP, SMA, SMK, hingga perguruan tinggi</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">📚</div>
                        <span>Temukan perpustakaan beserta alamat dan informasi layanannya</span>
                    </div>
                    <div class="feature">
                        <div class="feature-icon" aria-hidden="true">🔎</div>
                        <span>Akses informasi pendidikan dan perpustakaan dalam satu platform</span>
                    </div>
                </div>
            </div>

            <div class="info-footer">
                © {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.
            </div>
        </section>

        {{-- Formulir pendaftaran --}}
        <section class="register-form-area" aria-label="Formulir pendaftaran">
            <div class="register-form">

                <div class="mobile-brand">
                    <div class="mobile-brand-icon" aria-hidden="true">🎓</div>
                    <div class="mobile-brand-name">{{ $siteName }}</div>
                </div>

                <div class="register-title">
                    <h2>Buat Akun 🚀</h2>
                    <p>Daftarkan akun Anda untuk mulai menemukan informasi pendidikan dan perpustakaan.</p>
                </div>

                @if ($errors->any())
                    <div class="error-message" role="alert" aria-live="polite">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <span class="input-icon" aria-hidden="true">👤</span>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-input"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap Anda"
                                required
                                autofocus
                                autocomplete="name"
                                maxlength="255"
                            >
                        </div>
                    </div>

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
                                required
                                autocomplete="email"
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
                                placeholder="Buat kata sandi"
                                required
                                autocomplete="new-password"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('password', 'passwordToggle')"
                                id="passwordToggle"
                                aria-label="Tampilkan kata sandi"
                                aria-controls="password"
                                aria-pressed="false"
                            >👁</button>
                        </div>
                        <div class="password-info">Gunakan kata sandi yang mudah Anda ingat, tetapi sulit ditebak.</div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                        <div class="input-wrapper">
                            <span class="input-icon" aria-hidden="true">🔐</span>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-input"
                                placeholder="Masukkan kembali kata sandi"
                                required
                                autocomplete="new-password"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('password_confirmation', 'confirmationToggle')"
                                id="confirmationToggle"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                aria-controls="password_confirmation"
                                aria-pressed="false"
                            >👁</button>
                        </div>
                    </div>

                    <button type="submit" class="register-button">
                        Daftar Akun {{ $siteName }}
                    </button>
                </form>

                <div class="divider">atau</div>

                <div class="login-text">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">Masuk sekarang</a>
                </div>

                <a href="{{ url('/') }}" class="back-home">← Kembali ke Beranda</a>
            </div>
        </section>
    </main>

    <script>
        function togglePassword(inputId, buttonId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            button.textContent = isHidden ? '🙈' : '👁';
            button.setAttribute('aria-pressed', String(isHidden));
            button.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        }
    </script>
</body>
</html>
