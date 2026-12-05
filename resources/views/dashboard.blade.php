@php
    use App\Models\Setting;

    $siteName = Setting::getValue('site_name', 'TemuPendidikan');
    $siteTagline = Setting::getValue('site_tagline', 'Temukan Informasi Pendidikan dan Perpustakaan dengan Mudah');
    $siteDescription = Setting::getValue('site_description', 'Platform informasi pendidikan untuk membantu masyarakat menemukan sekolah dan perpustakaan.');
    $siteLogo = Setting::getValue('site_logo');
    $siteFavicon = Setting::getValue('site_favicon');
    $metaTitle = Setting::getValue('meta_title') ?: $siteName;
    $metaDescription = Setting::getValue('meta_description') ?: $siteDescription;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengguna - {{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if ($siteFavicon)
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3157c8;
            --primary-dark: #2445aa;
            --ink: #17233d;
            --muted: #71809a;
            --line: #e8edf5;
            --surface: #ffffff;
            --page: #f6f8fc;
            --shadow: 0 12px 34px rgba(27, 45, 82, .06);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { min-height: 100vh; background: var(--page); color: var(--ink); font-family: 'DM Sans', Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        .topbar { position: sticky; top: 0; z-index: 20; background: rgba(255,255,255,.94); border-bottom: 1px solid var(--line); backdrop-filter: blur(14px); }
        .topbar-inner { max-width: 1200px; min-height: 76px; margin: auto; padding: 0 28px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; text-decoration: none; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 19px; font-weight: 800; letter-spacing: -.5px; color: var(--ink); }
        .brand-mark { width: 42px; height: 42px; display: grid; place-items: center; overflow: hidden; border-radius: 13px; background: #edf2ff; color: var(--primary); }
        .brand-mark img { width: 100%; height: 100%; object-fit: contain; }
        .brand-name span { color: var(--primary); }
        .top-actions { display: flex; align-items: center; gap: 10px; }
        .nav-link, .logout-button { min-height: 42px; padding: 0 15px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--line); border-radius: 11px; background: #fff; color: #42516b; font: 600 13px 'DM Sans', sans-serif; text-decoration: none; transition: .2s ease; }
        .nav-link:hover { border-color: #cbd7f6; background: #f7f9ff; color: var(--primary); }
        .logout-button { cursor: pointer; background: #f8f9fc; }
        .logout-button:hover { background: #eef1f7; color: #263653; }
        .page { width: min(1200px, calc(100% - 56px)); margin: 0 auto; padding: 38px 0 64px; }
        .hero { position: relative; isolation: isolate; min-height: 260px; padding: 42px 46px; display: flex; align-items: center; justify-content: space-between; gap: 30px; overflow: hidden; border-radius: 24px; color: #fff; background: linear-gradient(115deg, #203d91 0%, #3157c8 58%, #4778df 100%); box-shadow: 0 18px 42px rgba(39, 75, 166, .17); }
        .hero::before, .hero::after { content: ''; position: absolute; z-index: -1; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; }
        .hero::before { width: 360px; height: 360px; right: 7%; top: -220px; }
        .hero::after { width: 500px; height: 500px; right: -90px; bottom: -390px; }
        .hero-copy { max-width: 690px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 17px; color: #dce6ff; font-size: 11px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; }
        .eyebrow::before { content: ''; width: 22px; height: 2px; border-radius: 2px; background: #a9c2ff; }
        .hero h1 { margin-bottom: 12px; font: 800 clamp(27px, 3.2vw, 39px)/1.2 'Plus Jakarta Sans', sans-serif; letter-spacing: -1.2px; }
        .hero h1 span { color: #d6e2ff; }
        .hero-description { max-width: 620px; color: rgba(255,255,255,.82); font-size: 14px; line-height: 1.8; }
        .hero-tagline { margin-top: 13px; color: #dce6ff; font-size: 12px; font-weight: 600; }
        .hero-symbol { width: 128px; height: 128px; flex: 0 0 128px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.22); border-radius: 32px; background: rgba(255,255,255,.1); font-size: 62px; transform: rotate(3deg); box-shadow: inset 0 1px 0 rgba(255,255,255,.12); }
        .section { margin-top: 42px; }
        .section-heading { margin-bottom: 20px; display: flex; align-items: end; justify-content: space-between; gap: 18px; }
        .section-kicker { margin-bottom: 6px; color: var(--primary); font-size: 10px; font-weight: 800; letter-spacing: 1.35px; text-transform: uppercase; }
        .section-title { color: var(--ink); font: 800 21px 'Plus Jakarta Sans', sans-serif; letter-spacing: -.45px; }
        .section-subtitle { margin-top: 6px; color: var(--muted); font-size: 13px; line-height: 1.65; }
        .education-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .category-card { min-height: 194px; padding: 22px; display: flex; flex-direction: column; align-items: flex-start; border: 1px solid var(--line); border-radius: 17px; background: var(--surface); text-decoration: none; box-shadow: 0 4px 16px rgba(27,45,82,.025); transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .category-card:hover { transform: translateY(-4px); border-color: #cbd7f6; box-shadow: var(--shadow); }
        .category-icon { width: 48px; height: 48px; margin-bottom: 19px; display: grid; place-items: center; border-radius: 14px; background: #f0f4ff; font-size: 24px; }
        .category-name { margin-bottom: 7px; color: var(--ink); font: 700 15px 'Plus Jakarta Sans', sans-serif; }
        .category-description { color: var(--muted); font-size: 12px; line-height: 1.65; }
        .category-action { margin-top: auto; padding-top: 16px; color: var(--primary); font-size: 12px; font-weight: 800; }
        .category-card.library-card { border-color: #d9e9e2; background: linear-gradient(145deg, #fff 0%, #f6fbf8 100%); }
        .library-card .category-icon { background: #e9f5ee; }
        .library-card .category-action { color: #25815a; }
        .favorite-panel { padding: 25px 28px; display: flex; align-items: center; justify-content: space-between; gap: 22px; border: 1px solid #e8eaf6; border-radius: 18px; background: #fff; box-shadow: 0 5px 20px rgba(27,45,82,.035); }
        .favorite-content { display: flex; align-items: center; gap: 17px; }
        .favorite-icon { width: 52px; height: 52px; flex: 0 0 52px; display: grid; place-items: center; border-radius: 15px; background: #fff0f2; font-size: 23px; }
        .favorite-title { margin-bottom: 5px; color: var(--ink); font: 700 15px 'Plus Jakarta Sans', sans-serif; }
        .favorite-description { max-width: 570px; color: var(--muted); font-size: 12px; line-height: 1.65; }
        .favorite-button { min-height: 43px; padding: 0 17px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; flex-shrink: 0; border-radius: 11px; background: #3157c8; color: white; font-size: 12px; font-weight: 800; text-decoration: none; transition: .2s ease; }
        .favorite-button:hover { background: #2445aa; transform: translateY(-1px); }
        .benefit-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .benefit-card { padding: 22px; border: 1px solid var(--line); border-radius: 16px; background: #fff; }
        .benefit-icon { width: 40px; height: 40px; margin-bottom: 14px; display: grid; place-items: center; border-radius: 12px; background: #f0f4ff; font-size: 20px; }
        .benefit-title { margin-bottom: 7px; color: var(--ink); font: 700 14px 'Plus Jakarta Sans', sans-serif; }
        .benefit-text { color: var(--muted); font-size: 12px; line-height: 1.7; }
        .benefit-link { display: inline-flex; margin-top: 13px; color: var(--primary); font-size: 12px; font-weight: 800; text-decoration: none; }
        .benefit-link:hover { text-decoration: underline; }
        .page-note { margin-top: 28px; padding: 17px 20px; display: flex; align-items: flex-start; gap: 12px; border: 1px solid #e5ebfa; border-radius: 14px; background: #f0f4ff; color: #526486; font-size: 12px; line-height: 1.7; }
        .page-note strong { color: #2e4d9d; }
        :focus-visible { outline: 3px solid rgba(49,87,200,.35); outline-offset: 3px; }
        @media (max-width: 1000px) { .education-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } .hero { padding: 36px; } }
        @media (max-width: 760px) { .topbar-inner { min-height: 68px; padding: 0 20px; } .page { width: min(100% - 40px, 620px); padding-top: 26px; } .hero { min-height: auto; padding: 31px; border-radius: 20px; } .hero-symbol { width: 90px; height: 90px; flex-basis: 90px; border-radius: 24px; font-size: 43px; } .education-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .benefit-grid { grid-template-columns: 1fr; } .section { margin-top: 34px; } }
        @media (max-width: 520px) { .topbar-inner { padding: 0 15px; } .brand { font-size: 16px; gap: 8px; } .brand-mark { width: 36px; height: 36px; border-radius: 11px; } .top-actions { gap: 6px; } .nav-link, .logout-button { min-height: 37px; padding: 0 10px; font-size: 11px; } .page { width: calc(100% - 30px); padding-top: 18px; } .hero { padding: 26px 22px; } .hero-symbol { display: none; } .hero h1 { font-size: 27px; } .hero-description { font-size: 12px; } .section-heading { align-items: flex-start; } .section-title { font-size: 18px; } .section-subtitle { font-size: 12px; } .education-grid { gap: 11px; } .category-card { min-height: 183px; padding: 16px; border-radius: 14px; } .category-icon { width: 42px; height: 42px; margin-bottom: 15px; font-size: 21px; } .category-name { font-size: 13px; } .category-description { font-size: 11px; } .category-action { font-size: 11px; } .favorite-panel { align-items: stretch; flex-direction: column; padding: 20px; } .favorite-button { width: 100%; } .favorite-content { align-items: flex-start; } .benefit-card { padding: 19px; } }
        @media (max-width: 350px) { .brand { font-size: 14px; } .nav-link { display: none; } .education-grid { grid-template-columns: 1fr; } .category-card { min-height: 160px; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('dashboard') }}" class="brand" aria-label="Beranda dashboard {{ $siteName }}">
                <span class="brand-mark">
                    @if ($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteName }}">
                    @else
                        <span aria-hidden="true">🎓</span>
                    @endif
                </span>
                <span class="brand-name">{{ $siteName }}</span>
            </a>
            <div class="top-actions">
                <a href="{{ route('favorites.index') }}" class="nav-link">♡ <span>Favorit Saya</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Keluar <span aria-hidden="true">↗</span></button>
                </form>
            </div>
        </div>
    </header>

    <main class="page">
        <section class="hero" aria-labelledby="welcome-title">
            <div class="hero-copy">
                <div class="eyebrow">Ruang informasi pendidikan</div>
                <h1 id="welcome-title">Selamat datang,<br><span>{{ Auth::user()->name }}</span></h1>
                <p class="hero-description">{{ $siteDescription }}</p>
                @if ($siteTagline)
                    <p class="hero-tagline">{{ $siteTagline }}</p>
                @endif
            </div>
            <div class="hero-symbol" aria-hidden="true">📚</div>
        </section>

        <section class="section" aria-labelledby="education-heading">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">Jelajahi informasi</div>
                    <h2 class="section-title" id="education-heading">Temukan berdasarkan kategori</h2>
                    <p class="section-subtitle">Pilih jenjang pendidikan atau perpustakaan yang ingin Anda cari.</p>
                </div>
            </div>

            <div class="education-grid">
                <a href="{{ route('pendidikan.level', 'TK') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">🧸</span>
                    <span class="category-name">TK / Sederajat</span>
                    <span class="category-description">Informasi taman kanak-kanak dan pendidikan anak usia dini.</span>
                    <span class="category-action">Jelajahi sekolah <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('pendidikan.level', 'SD') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">🎒</span>
                    <span class="category-name">SD / Sederajat</span>
                    <span class="category-description">Temukan sekolah dasar sesuai lokasi yang Anda inginkan.</span>
                    <span class="category-action">Jelajahi sekolah <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('pendidikan.level', 'SMP') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">📘</span>
                    <span class="category-name">SMP / Sederajat</span>
                    <span class="category-description">Lihat informasi sekolah menengah pertama.</span>
                    <span class="category-action">Jelajahi sekolah <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('pendidikan.level', 'SMA') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">🎓</span>
                    <span class="category-name">SMA / Sederajat</span>
                    <span class="category-description">Temukan sekolah menengah atas dan informasi terkait.</span>
                    <span class="category-action">Jelajahi sekolah <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('pendidikan.level', 'SMK') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">🛠️</span>
                    <span class="category-name">SMK</span>
                    <span class="category-description">Jelajahi sekolah kejuruan dan bidang keahlian.</span>
                    <span class="category-action">Jelajahi sekolah <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('pendidikan.level', 'UNIVERSITAS') }}" class="category-card">
                    <span class="category-icon" aria-hidden="true">🏛️</span>
                    <span class="category-name">Perguruan Tinggi</span>
                    <span class="category-description">Cari universitas dan perguruan tinggi yang tersedia.</span>
                    <span class="category-action">Jelajahi kampus <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('libraries.index') }}" class="category-card library-card">
                    <span class="category-icon" aria-hidden="true">📖</span>
                    <span class="category-name">Perpustakaan</span>
                    <span class="category-description">Temukan perpustakaan, lokasi, jam layanan, dan fasilitasnya.</span>
                    <span class="category-action">Jelajahi perpustakaan <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </section>

        <section class="section" aria-labelledby="favorite-heading">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">Akses cepat</div>
                    <h2 class="section-title" id="favorite-heading">Simpan pilihan Anda</h2>
                    <p class="section-subtitle">Buka kembali sekolah yang telah Anda tandai sebagai favorit.</p>
                </div>
            </div>
            <div class="favorite-panel">
                <div class="favorite-content">
                    <div class="favorite-icon" aria-hidden="true">♡</div>
                    <div>
                        <h3 class="favorite-title">Sekolah Favorit Saya</h3>
                        <p class="favorite-description">Daftar sekolah pilihan Anda tersimpan di akun, sehingga lebih mudah ditemukan kembali kapan saja.</p>
                    </div>
                </div>
                <a href="{{ route('favorites.index') }}" class="favorite-button">Lihat daftar favorit <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="section" aria-labelledby="benefit-heading">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">TemuPendidikan</div>
                    <h2 class="section-title" id="benefit-heading">Informasi dalam satu tempat</h2>
                    <p class="section-subtitle">Manfaatkan fitur untuk menemukan informasi yang Anda butuhkan.</p>
                </div>
            </div>
            <div class="benefit-grid">
                <article class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">📍</div>
                    <h3 class="benefit-title">Pencarian berdasarkan lokasi</h3>
                    <p class="benefit-text">Telusuri informasi pendidikan berdasarkan wilayah, seperti kota, kecamatan, dan kelurahan.</p>
                </article>
                <article class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">🏫</div>
                    <h3 class="benefit-title">Informasi lembaga pendidikan</h3>
                    <p class="benefit-text">Lihat informasi sekolah, alamat, status, akreditasi, dan detail lain yang tersedia.</p>
                </article>
                <article class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">📚</div>
                    <h3 class="benefit-title">Informasi perpustakaan</h3>
                    <p class="benefit-text">Temukan lokasi perpustakaan beserta informasi kontak, jam layanan, dan fasilitas yang tersedia.</p>
                    <a href="{{ route('libraries.index') }}" class="benefit-link">Lihat perpustakaan →</a>
                </article>
            </div>
        </section>
    </main>

    @include('layouts.footer')
</body>
</html>
