@php
    // Pengaturan website yang dibagikan melalui AppServiceProvider.
    $siteSettings = $siteSettings ?? collect();

    $siteName = $siteSettings->get('site_name') ?: 'TemuPendidikan';
    $siteTagline = $siteSettings->get('site_tagline') ?: 'Direktori Informasi Pendidikan';
    $siteDescription = $siteSettings->get('site_description')
        ?: 'TemuPendidikan membantu Anda menemukan informasi sekolah dan perpustakaan berdasarkan lokasi dan kebutuhan.';

    $siteLogo = $siteSettings->get('site_logo');
    $siteFavicon = $siteSettings->get('site_favicon');

    $metaTitle = $siteSettings->get('meta_title') ?: ($siteName . ' — Direktori Sekolah dan Perpustakaan');
    $metaDescription = $siteSettings->get('meta_description') ?: $siteDescription;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#2563eb">
    <title>{{ $metaTitle }}</title>

    @if ($siteFavicon)
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --ink: #172033;
            --muted: #64748b;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --container: 1160px;
            --radius: 18px;
            --shadow: 0 18px 50px rgba(15, 23, 42, .08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 100px; }
        body {
            color: var(--ink);
            background: var(--surface);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        button { font: inherit; }
        .container { width: min(var(--container), calc(100% - 40px)); margin-inline: auto; }

        /* Navigation */
        .site-header {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid rgba(226,232,240,.85);
            backdrop-filter: blur(14px);
        }
        .navbar { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            color: white; background: var(--primary); border-radius: 13px;
            box-shadow: 0 7px 18px rgba(37,99,235,.2);
        }
        .brand-mark svg { width: 23px; height: 23px; }
        .brand-name { font: 800 18px/1.1 "Plus Jakarta Sans", Inter, sans-serif; letter-spacing: -.6px; }
        .brand-name span { color: var(--primary); }
        .nav-links { display: flex; align-items: center; gap: 30px; }
        .nav-links a { color: #475569; font-size: 14px; font-weight: 600; transition: color .2s; }
        .nav-links a:hover { color: var(--primary); }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 44px; padding: 0 18px; border-radius: 11px;
            font-size: 14px; font-weight: 700; transition: .2s ease;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-primary { color: #fff; background: var(--primary); box-shadow: 0 7px 16px rgba(37,99,235,.16); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-outline { color: #334155; border-color: var(--border); background: #fff; }
        .btn-outline:hover { border-color: #93c5fd; color: var(--primary); background: #f8fbff; }
        .menu-toggle { display: none; width: 42px; height: 42px; border: 1px solid var(--border); border-radius: 11px; background: #fff; color: var(--ink); cursor: pointer; }

        /* Hero */
        .hero { padding: 76px 0 70px; overflow: hidden; background: linear-gradient(180deg, #f8fbff 0%, #fff 100%); }
        .hero-grid { display: grid; grid-template-columns: 1.02fr .98fr; align-items: center; gap: 58px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; padding: 7px 12px;
            color: #1d4ed8; background: #eaf2ff; border: 1px solid #dbeafe;
            border-radius: 999px; font-size: 12px; font-weight: 800; letter-spacing: .35px;
        }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #3b82f6; }
        .hero h1 {
            max-width: 650px; margin-top: 22px;
            font: 800 clamp(36px, 5vw, 56px)/1.13 "Plus Jakarta Sans", Inter, sans-serif;
            letter-spacing: -2.1px; color: #14213a;
        }
        .hero h1 span { color: var(--primary); }
        .hero-copy { max-width: 570px; margin-top: 21px; color: var(--muted); font-size: 16px; line-height: 1.85; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
        .hero-note { display: flex; align-items: center; gap: 9px; margin-top: 23px; color: #64748b; font-size: 12px; }
        .hero-note svg { width: 17px; height: 17px; color: #16a34a; flex: 0 0 auto; }
        .hero-visual { position: relative; }
        .hero-photo {
            width: 100%; height: 410px; object-fit: cover; object-position: center;
            border-radius: 25px; box-shadow: 0 24px 60px rgba(30,64,175,.15);
            border: 7px solid rgba(255,255,255,.9);
        }
        .photo-caption {
            position: absolute; left: -22px; bottom: 24px; max-width: 235px;
            padding: 15px 17px; background: #fff; border: 1px solid var(--border);
            border-radius: 15px; box-shadow: var(--shadow);
        }
        .photo-caption strong { display: block; color: var(--ink); font-size: 13px; }
        .photo-caption span { display: block; margin-top: 3px; color: var(--muted); font-size: 11px; }

        /* Statistics */
        .stats-wrap { position: relative; z-index: 2; margin-top: -1px; }
        .stats { display: grid; grid-template-columns: repeat(2, 1fr); background: #fff; border: 1px solid var(--border); border-radius: 17px; box-shadow: 0 12px 35px rgba(15,23,42,.045); }
        .stat { display: flex; align-items: center; justify-content: center; gap: 14px; padding: 24px 18px; }
        .stat + .stat { border-left: 1px solid var(--border); }
        .stat-icon { width: 43px; height: 43px; display: grid; place-items: center; color: var(--primary); background: var(--primary-soft); border-radius: 13px; }
        .stat-icon svg { width: 22px; height: 22px; }
        .stat-number { display: block; color: var(--ink); font: 800 25px/1.1 "Plus Jakarta Sans", Inter, sans-serif; }
        .stat-label { display: block; margin-top: 4px; color: var(--muted); font-size: 12px; }

        /* General sections */
        .section { padding: 88px 0; }
        .section-soft { background: var(--surface-soft); }
        .section-heading { max-width: 650px; margin: 0 auto 42px; text-align: center; }
        .section-kicker { color: var(--primary); font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; }
        .section-title { margin-top: 10px; color: #172033; font: 800 clamp(27px, 3.5vw, 36px)/1.25 "Plus Jakarta Sans", Inter, sans-serif; letter-spacing: -1px; }
        .section-description { margin-top: 12px; color: var(--muted); font-size: 14px; line-height: 1.8; }

        /* Directory cards */
        .directory-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .directory-card { overflow: hidden; background: #fff; border: 1px solid var(--border); border-radius: 19px; transition: transform .22s, box-shadow .22s, border-color .22s; }
        .directory-card:hover { transform: translateY(-4px); border-color: #bfdbfe; box-shadow: var(--shadow); }
        .directory-image { height: 225px; overflow: hidden; background: #eaf2ff; }
        .directory-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .35s; }
        .directory-card:hover .directory-image img { transform: scale(1.035); }
        .library-art { height: 100%; display: grid; place-items: center; color: #1d4ed8; background: radial-gradient(circle at 75% 20%, #dbeafe 0 12%, transparent 13%), linear-gradient(135deg, #eff6ff, #dbeafe); }
        .library-art-inner { display: grid; justify-items: center; gap: 8px; padding: 20px; text-align: center; }
        .library-art svg { width: 76px; height: 76px; padding: 16px; color: #2563eb; background: rgba(255,255,255,.82); border: 1px solid #bfdbfe; border-radius: 22px; }
        .library-art strong { color: #1e3a8a; font: 800 16px "Plus Jakarta Sans", sans-serif; }
        .library-art span { color: #64748b; font-size: 11px; }
        .directory-body { padding: 25px; }
        .directory-icon { width: 44px; height: 44px; display: grid; place-items: center; margin-bottom: 14px; color: var(--primary); background: var(--primary-soft); border-radius: 13px; }
        .directory-icon svg { width: 23px; height: 23px; }
        .directory-body h3 { font: 800 20px/1.3 "Plus Jakarta Sans", Inter, sans-serif; }
        .directory-body p { min-height: 52px; margin-top: 9px; color: var(--muted); font-size: 13px; line-height: 1.8; }
        .text-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 18px; color: var(--primary); font-size: 13px; font-weight: 800; }
        .text-link span { transition: transform .2s; }
        .text-link:hover span { transform: translateX(4px); }

        /* How it works */
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .step { padding: 26px 22px; background: #fff; border: 1px solid var(--border); border-radius: 16px; }
        .step-number { width: 38px; height: 38px; display: grid; place-items: center; color: #fff; background: var(--primary); border-radius: 12px; font: 800 15px "Plus Jakarta Sans", sans-serif; }
        .step h3 { margin-top: 18px; font: 800 16px "Plus Jakarta Sans", sans-serif; }
        .step p { margin-top: 8px; color: var(--muted); font-size: 13px; line-height: 1.8; }

        /* Closing CTA */
        .closing { padding: 0 0 84px; }
        .closing-panel { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 34px 40px; color: #fff; background: linear-gradient(115deg, #1d4ed8, #2563eb 65%, #3b82f6); border-radius: 20px; }
        .closing-panel h2 { font: 800 23px/1.3 "Plus Jakarta Sans", Inter, sans-serif; }
        .closing-panel p { margin-top: 7px; color: #dbeafe; font-size: 13px; }
        .closing-panel .btn { flex-shrink: 0; color: #1d4ed8; background: #fff; }
        .closing-panel .btn:hover { background: #eff6ff; }

        /* Footer */
        .site-footer { padding: 54px 0 22px; color: #cbd5e1; background: #111c31; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 50px; padding-bottom: 38px; }
        .footer-brand .brand-name { color: #fff; }
        .footer-brand p { max-width: 350px; margin-top: 17px; color: #94a3b8; font-size: 13px; line-height: 1.8; }
        .footer-heading { margin-bottom: 15px; color: #fff; font-size: 13px; font-weight: 800; }
        .footer-links { display: grid; gap: 10px; }
        .footer-links a { width: fit-content; color: #aab7ca; font-size: 12px; transition: color .2s; }
        .footer-links a:hover { color: #fff; }
        .footer-bottom { display: flex; justify-content: space-between; gap: 15px; padding-top: 20px; border-top: 1px solid rgba(148,163,184,.18); color: #8190a7; font-size: 11px; }

        @media (max-width: 900px) {
            .nav-links { gap: 17px; }
            .hero-grid { gap: 30px; }
            .hero-photo { height: 360px; }
            .photo-caption { left: -10px; }
        }
        @media (max-width: 720px) {
            .container { width: min(var(--container), calc(100% - 32px)); }
            .navbar { min-height: 68px; }
            .menu-toggle { display: grid; place-items: center; }
            .nav-links {
                display: none; position: absolute; top: 68px; left: 16px; right: 16px;
                padding: 17px; flex-direction: column; align-items: stretch; gap: 0;
                background: #fff; border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow);
            }
            .nav-links.open { display: flex; }
            .nav-links a { padding: 11px 8px; }
            .nav-actions { display: none; }
            .hero { padding: 55px 0 52px; }
            .hero-grid { grid-template-columns: 1fr; gap: 34px; }
            .hero h1 { font-size: clamp(34px, 9vw, 46px); letter-spacing: -1.5px; }
            .hero-copy { font-size: 14px; }
            .hero-photo { height: 290px; }
            .photo-caption { left: 12px; bottom: 13px; }
            .stats { grid-template-columns: 1fr 1fr; }
            .stat { justify-content: flex-start; padding: 18px 13px; }
            .stat + .stat { border-left: 1px solid var(--border); }
            .stat:nth-child(3) { grid-column: 1 / -1; border-top: 1px solid var(--border); border-left: 0; }
            .stat-number { font-size: 22px; }
            .section { padding: 66px 0; }
            .directory-grid, .steps { grid-template-columns: 1fr; }
            .directory-image { height: 210px; }
            .closing { padding-bottom: 64px; }
            .closing-panel { align-items: flex-start; flex-direction: column; padding: 27px 23px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 30px; }
            .footer-brand { grid-column: 1 / -1; }
            .footer-bottom { flex-direction: column; }
        }
        @media (max-width: 420px) {
            .brand-name { font-size: 16px; }
            .brand-mark { width: 38px; height: 38px; }
            .hero-actions { flex-direction: column; }
            .hero-actions .btn { width: 100%; }
            .stat-icon { width: 37px; height: 37px; }
            .stat-number { font-size: 19px; }
            .stat-label { font-size: 11px; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-brand { grid-column: auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} - Beranda">
                @if ($siteLogo)
                    <img
                        src="{{ asset('storage/' . $siteLogo) }}"
                        alt="Logo {{ $siteName }}"
                        style="width: 42px; height: 42px; object-fit: contain;"
                    >
                @else
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-5 9 5-9 5-9-5Z"/><path d="M7 11.2V16c3.2 2.4 6.8 2.4 10 0v-4.8M21 9v6"/></svg>
                    </span>
                @endif
                <span class="brand-name">{{ $siteName }}</span>
            </a>

            <nav class="nav-links" id="navLinks" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="#direktori">Direktori</a>
                <a href="#cara-menggunakan">Cara Menggunakan</a>
                <a href="#tentang">Tentang</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-outline" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>

            <button class="menu-toggle" type="button" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot"></span> {{ $siteTagline }}</div>
                    <h1>Temukan Sekolah dan Perpustakaan <span>dengan Lebih Mudah.</span></h1>
                    <p class="hero-copy">{{ $siteDescription }} Daftar akun terlebih dahulu untuk mulai mengakses direktori dan fitur yang tersedia.</p>
                    <div class="hero-actions">
                        @auth
                            <a class="btn btn-primary" href="{{ route('pendidikan.schools') }}">Cari Sekolah <span aria-hidden="true">→</span></a>
                            <a class="btn btn-outline" href="{{ route('libraries.index') }}">Cari Perpustakaan <span aria-hidden="true">→</span></a>
                        @else
                            <a class="btn btn-primary" href="{{ route('register') }}">Daftar untuk Memulai <span aria-hidden="true">→</span></a>
                            <a class="btn btn-outline" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
                        @endauth
                    </div>
                    <div class="hero-note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                        Pendaftaran diperlukan sebelum menjelajahi direktori TemuPendidikan.
                    </div>
                </div>

                <div class="hero-visual">
                    <img class="hero-photo" src="{{ asset('images/hero-school.jpg') }}" alt="Lingkungan sekolah" onerror="this.onerror=null;this.src='{{ asset('images/hero-schooll.png') }}';">
                    <div class="photo-caption">
                        <strong>Informasi pendidikan dalam satu tempat</strong>
                        <span>Jelajahi sekolah dan perpustakaan sesuai kebutuhan Anda.</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-wrap" aria-label="Ringkasan data direktori">
            <div class="container">
                <div class="stats">
                    <div class="stat">
                        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                        <div><span class="stat-number">{{ number_format($totalUsers ?? 0, 0, ',', '.') }}</span><span class="stat-label">Pengguna terdaftar</span></div>
                    </div>
                    <div class="stat">
                        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/></svg></div>
                        <div><span class="stat-number">{{ number_format($totalSchools ?? 0, 0, ',', '.') }}</span><span class="stat-label">Sekolah terdata</span></div>
                    </div>
                    <div class="stat">
                        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M8 6h8M8 10h8"/></svg></div>
                        <div><span class="stat-number">{{ number_format($totalLibraries ?? 0, 0, ',', '.') }}</span><span class="stat-label">Perpustakaan terdata</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="direktori">
            <div class="container">
                <div class="section-heading">
                    <div class="section-kicker">Jelajahi direktori</div>
                    <h2 class="section-title">Informasi yang Anda butuhkan, lebih mudah ditemukan</h2>
                    <p class="section-description">Pilih jenis informasi pendidikan yang ingin Anda cari. TemuPendidikan menyediakan direktori sekolah dan perpustakaan dalam satu platform.</p>
                </div>

                <div class="directory-grid">
                    <article class="directory-card">
                        <div class="directory-image">
                            <img
                                src="{{ asset('images/sekolah.webp') }}"
                                alt="Gedung sekolah"
                                loading="lazy"
                            >
                        </div>
                        <div class="directory-body">
                            <div class="directory-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-6 9 6v11a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9Z"/><path d="M9 21v-7h6v7M9 10h.01M15 10h.01"/></svg></div>
                            <h3>Direktori Sekolah</h3>
                            <p>Temukan informasi sekolah berdasarkan jenjang pendidikan dan wilayah. Lihat detail sekolah dan informasi yang tersedia.</p>
                            @auth
                                <a class="text-link" href="{{ route('pendidikan.schools') }}">Jelajahi sekolah <span>→</span></a>
                            @else
                                <a class="text-link" href="{{ route('register') }}">Daftar untuk mengakses <span>→</span></a>
                            @endauth
                        </div>
                    </article>

                    <article class="directory-card">
                        <div class="directory-image">
                            <img
                                src="{{ asset('images/perpustakaan.jpg') }}"
                                alt="Suasana interior perpustakaan"
                                loading="lazy"
                            >
                        </div>
                        <div class="directory-body">
                            <div class="directory-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M8 6h8M8 10h8"/></svg></div>
                            <h3>Direktori Perpustakaan</h3>
                            <p>Temukan informasi perpustakaan, alamat, dan detail fasilitas yang telah dicatat di dalam direktori.</p>
                            @auth
                                <a class="text-link" href="{{ route('libraries.index') }}">Jelajahi perpustakaan <span>→</span></a>
                            @else
                                <a class="text-link" href="{{ route('register') }}">Daftar untuk mengakses <span>→</span></a>
                            @endauth
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="cara-menggunakan">
            <div class="container">
                <div class="section-heading">
                    <div class="section-kicker">Cara menggunakan</div>
                    <h2 class="section-title">Tiga langkah menemukan informasi</h2>
                    <p class="section-description">Ikuti tiga langkah berikut untuk mulai menggunakan layanan TemuPendidikan.</p>
                </div>
                <div class="steps">
                    <article class="step">
                        <div class="step-number">01</div>
                        <h3>Daftar akun</h3>
                        <p>Buat akun TemuPendidikan melalui halaman pendaftaran dan lengkapi informasi yang diminta.</p>
                    </article>
                    <article class="step">
                        <div class="step-number">02</div>
                        <h3>Masuk ke akun</h3>
                        <p>Gunakan email dan kata sandi yang telah didaftarkan untuk masuk ke TemuPendidikan.</p>
                    </article>
                    <article class="step">
                        <div class="step-number">03</div>
                        <h3>Jelajahi direktori</h3>
                        <p>Pilih direktori sekolah atau perpustakaan, gunakan pencarian, lalu lihat informasi detail yang tersedia.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="closing" id="tentang">
            <div class="container">
                <div class="closing-panel">
                    <div>
                        <h2>Mulai perjalanan Anda bersama TemuPendidikan.</h2>
                        <p>Daftar akun untuk mengakses direktori sekolah dan perpustakaan serta menemukan informasi pendidikan yang Anda butuhkan.</p>
                    </div>
                    @auth
                        <a class="btn" href="{{ route('pendidikan.schools') }}">Jelajahi Direktori <span aria-hidden="true">→</span></a>
                    @else
                        <a class="btn" href="{{ route('register') }}">Daftar Sekarang <span aria-hidden="true">→</span></a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="kontak">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} - Beranda">
                        @if ($siteLogo)
                            <img
                                src="{{ asset('storage/' . $siteLogo) }}"
                                alt="Logo {{ $siteName }}"
                                style="width: 42px; height: 42px; object-fit: contain;"
                            >
                        @else
                            <span class="brand-mark" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-5 9 5-9 5-9-5Z"/><path d="M7 11.2V16c3.2 2.4 6.8 2.4 10 0v-4.8M21 9v6"/></svg>
                            </span>
                        @endif
                        <span class="brand-name">{{ $siteName }}</span>
                    </a>
                    <p>{{ $siteDescription }}</p>
                </div>
                <div>
                    <h3 class="footer-heading">Navigasi</h3>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">Beranda</a>
                        @auth
                            <a href="{{ route('pendidikan.schools') }}">Direktori Sekolah</a>
                            <a href="{{ route('libraries.index') }}">Direktori Perpustakaan</a>
                        @else
                            <a href="{{ route('register') }}">Daftar untuk mengakses direktori</a>
                        @endauth
                        <a href="#cara-menggunakan">Cara Menggunakan</a>
                    </div>
                </div>
                <div>
                    <h3 class="footer-heading">Akun</h3>
                    <div class="footer-links">
                        @auth
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}">Masuk</a>
                            <a href="{{ route('register') }}">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} TemuPendidikan. Hak cipta dilindungi.</span>
                <span>Direktori Informasi Pendidikan</span>
            </div>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function () {
                const isOpen = navLinks.classList.toggle('open');
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            navLinks.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    navLinks.classList.remove('open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }
    </script>
</body>
</html>
