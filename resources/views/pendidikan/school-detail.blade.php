
@php
    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');
    $siteTagline = $siteSettings->get('site_tagline', 'Temukan pendidikan di sekitarmu');
    $siteDescription = $siteSettings->get(
        'site_description',
        'Temukan informasi sekolah berdasarkan jenjang dan lokasi melalui ' . $siteName . '.'
    );
    $siteLogo = $siteSettings->get('site_logo');
    $siteFavicon = $siteSettings->get('site_favicon');
    $metaDescription = $siteSettings->get('meta_description', $siteDescription);

    $pageTitle = $school->name . ' - ' . $siteName;

    /*
     * AdminSchoolController menyimpan foto menggunakan:
     * store('schools', 'public')
     * sehingga file berada di storage/app/public/schools.
     */
    $photoPath = $school->photo
        ? ltrim(str_replace('\\', '/', trim($school->photo)), '/')
        : null;

    // Mendukung data lama yang mungkin menyimpan awalan storage/.
    if ($photoPath && str_starts_with($photoPath, 'storage/')) {
        $photoPath = substr($photoPath, strlen('storage/'));
    }

    $photoExists = $photoPath
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($photoPath);

    $hasCoordinates =
        $school->latitude !== null &&
        $school->longitude !== null &&
        $school->latitude !== '' &&
        $school->longitude !== '';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Informasi lengkap {{ $school->name }} meliputi profil, alamat, akreditasi, dan lokasi sekolah. {{ $metaDescription }}">

    <meta name="theme-color" content="#3156d9">

    <title>{{ $pageTitle }}</title>

    @if($siteFavicon)
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        :root {
            --primary: #3156d9;
            --primary-dark: #2445bd;
            --ink: #172033;
            --muted: #64748b;
            --line: #e7ebf2;
            --surface: #ffffff;
            --page: #f5f7fb;
            --green: #13865c;
            --shadow: 0 12px 32px rgba(15, 23, 42, .055);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--page);
            font-family: 'DM Sans', Arial, sans-serif;
            line-height: 1.65;
        }

        a { color: inherit; text-decoration: none; }

        button { font: inherit; }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(16px);
        }

        .navbar-container {
            width: min(1160px, calc(100% - 40px));
            min-height: 74px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex: 0 0 auto;
            border-radius: 13px;
            color: white;
            background: linear-gradient(135deg, #3156d9, #7185f0);
            box-shadow: 0 8px 18px rgba(49,86,217,.2);
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            padding: 3px;
            object-fit: contain;
            border-radius: inherit;
        }

        .brand-name {
            overflow-wrap: anywhere;
        }

        .brand-name span { color: var(--primary); }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            color: #475569;
            background: #f4f6fa;
            border: 1px solid var(--line);
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .back-button:hover {
            color: var(--primary);
            background: #eef2ff;
            border-color: #dbe3ff;
        }

        .page-container {
            width: min(1100px, calc(100% - 40px));
            margin: auto;
            padding: 30px 0 65px;
        }

        .success-message {
            margin-bottom: 18px;
            padding: 13px 17px;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            color: #047857;
            background: #ecfdf5;
            font-size: 13px;
            font-weight: 700;
        }

        .hero-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: white;
            box-shadow: var(--shadow);
            margin-bottom: 22px;
        }

        .school-photo, .hero-placeholder {
            width: 100%;
            height: 410px;
            display: block;
        }

        .school-photo {
            object-fit: cover;
            background: #e9eef8;
        }

        .hero-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #64748b;
            background: linear-gradient(135deg, #dbeafe, #f1f5ff);
            font-size: 13px;
            font-weight: 600;
        }

        .placeholder-icon { font-size: 64px; }

        .hero-content { padding: 28px 30px 30px; }

        .school-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            color: #3156d9;
            background: #eef2ff;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .6px;
        }

        .school-title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin: 13px 0 10px;
        }

        .school-title {
            margin: 0;
            color: #111827;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(25px, 3vw, 34px);
            line-height: 1.25;
            letter-spacing: -.8px;
            overflow-wrap: anywhere;
        }

        .school-location {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            max-width: 800px;
            color: var(--muted);
            font-size: 14px;
        }

        .school-location svg {
            flex: 0 0 auto;
            width: 18px;
            height: 18px;
            margin-top: 3px;
            color: #8191ad;
        }

        .favorite-form {
            flex: 0 0 auto;
            margin: 0;
        }

        .favorite-button {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border: 1px solid var(--primary);
            border-radius: 11px;
            color: white;
            background: var(--primary);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .favorite-button:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .favorite-button.is-favorite {
            color: #e11d48;
            background: #fff1f2;
            border-color: #fecdd3;
        }

        .favorite-button.is-favorite:hover {
            color: #be123c;
            background: #ffe4e6;
            border-color: #fda4af;
        }

        .heart { font-size: 16px; line-height: 1; }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .card, .map-card {
            min-width: 0;
            padding: 25px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 24px rgba(15,23,42,.045);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 21px;
            color: #172033;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .title-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 10px;
            color: var(--primary);
            background: #eef2ff;
            font-size: 17px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f2f6;
        }

        .info-item:first-child { padding-top: 0; }

        .info-item:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .info-label {
            color: #718096;
            font-size: 12px;
        }

        .info-value {
            max-width: 62%;
            text-align: right;
            color: #1e293b;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .status-negeri { color: #13865c; }

        .status-swasta { color: #7650bd; }

        .accreditation {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 31px;
            padding: 4px 9px;
            border-radius: 8px;
            color: #93620c;
            background: #fff7df;
            font-weight: 900;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .subheading {
            margin: 24px 0 9px;
            color: #172033;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        .address-box {
            padding: 14px 15px;
            border: 1px solid #e6ebf3;
            border-radius: 12px;
            color: #526176;
            background: #f8fafc;
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .action-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }

        .action-link {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 12px;
            border: 1px solid #dbe3ff;
            border-radius: 10px;
            color: var(--primary);
            background: #f4f6ff;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
            transition: .2s ease;
        }

        .action-link:hover {
            color: white;
            background: var(--primary);
            border-color: var(--primary);
        }

        .action-link.secondary {
            color: #475569;
            background: white;
            border-color: var(--line);
        }

        .action-link.secondary:hover {
            color: white;
            background: #334155;
            border-color: #334155;
        }

        .map-card { padding: 25px; }

        .map-description {
            margin: -12px 0 15px 45px;
            color: #94a3b8;
            font-size: 12px;
        }

        .school-map {
            width: 100%;
            height: 360px;
            border-radius: 13px;
            overflow: hidden;
            background: #edf2f7;
        }

        .map-unavailable {
            padding: 18px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            color: #64748b;
            background: #f8fafc;
            font-size: 13px;
        }

        .footer {
            padding: 25px 20px;
            border-top: 1px solid var(--line);
            color: #94a3b8;
            background: white;
            font-size: 12px;
            text-align: center;
        }

        a:focus-visible, button:focus-visible {
            outline: 3px solid rgba(49,86,217,.3);
            outline-offset: 3px;
        }

        @media (max-width: 800px) {
            .content-grid { grid-template-columns: 1fr; }
            .school-photo, .hero-placeholder { height: 300px; }
        }

        @media (max-width: 560px) {
            .navbar-container, .page-container {
                width: calc(100% - 26px);
            }

            .navbar-container { min-height: 66px; }

            .brand { font-size: 17px; }

            .brand-mark {
                width: 38px;
                height: 38px;
            }

            .back-button {
                padding: 9px 11px;
                font-size: 11px;
            }

            .page-container { padding: 19px 0 42px; }

            .school-photo, .hero-placeholder { height: 235px; }

            .hero-content { padding: 20px; }

            .school-title-row {
                flex-direction: column;
                gap: 13px;
            }

            .school-title { font-size: 25px; }

            .favorite-button { min-height: 40px; }

            .card, .map-card { padding: 19px; }

            .info-item { gap: 10px; }

            .info-value { max-width: 58%; }

            .action-links { grid-template-columns: 1fr; }

            .school-map { height: 280px; }

            .map-description { margin-left: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="navbar-container">

            <a href="{{ route('dashboard') }}"
               class="brand"
               aria-label="{{ $siteName }} - Dashboard">

                <span class="brand-mark" aria-hidden="true">
                    @if($siteLogo)
                        <img
                            src="{{ asset('storage/' . $siteLogo) }}"
                            alt=""
                            class="brand-logo"
                        >
                    @else
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"
                                  stroke="currentColor"
                                  stroke-width="1.8"
                                  stroke-linejoin="round"/>
                            <path d="M6 11v5.2c3.7 2.5 8.3 2.5 12 0V11M21.5 9v6"
                                  stroke="currentColor"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>
                    @endif
                </span>

                <span class="brand-name">{{ $siteName }}</span>
            </a>

            <a href="{{ url()->previous() }}" class="back-button">
                <span aria-hidden="true">←</span> Kembali
            </a>

        </div>
    </nav>

    <main class="page-container">

        @if(session('success'))
            <div class="success-message" role="status">
                {{ session('success') }}
            </div>
        @endif

        <section class="hero-card">

            @if($photoExists)
                <img
                    src="{{ asset('storage/' . $photoPath) }}"
                    alt="Foto {{ $school->name }}"
                    class="school-photo"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                <div class="hero-placeholder" style="display:none;">
                    <span class="placeholder-icon" aria-hidden="true">🏫</span>
                    <span>Foto sekolah tidak dapat dimuat</span>
                </div>
            @else
                <div class="hero-placeholder">
                    <span class="placeholder-icon" aria-hidden="true">🏫</span>
                    <span>Foto sekolah belum tersedia</span>
                </div>
            @endif

            <div class="hero-content">

                <span class="school-badge">
                    {{ $school->level ?: 'INFORMASI SEKOLAH' }}
                </span>

                <div class="school-title-row">

                    <h1 class="school-title">
                        {{ $school->name }}
                    </h1>

                    <form
                        action="{{ $isFavorite ? route('favorites.destroy', $school) : route('favorites.store', $school) }}"
                        method="POST"
                        class="favorite-form"
                    >
                        @csrf

                        @if($isFavorite)
                            @method('DELETE')
                        @endif

                        <button
                            type="submit"
                            class="favorite-button {{ $isFavorite ? 'is-favorite' : '' }}"
                        >
                            <span class="heart" aria-hidden="true">
                                {{ $isFavorite ? '♥' : '♡' }}
                            </span>

                            <span>
                                {{ $isFavorite ? 'Hapus Favorit' : 'Tambah Favorit' }}
                            </span>
                        </button>
                    </form>

                </div>

                <div class="school-location">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                              stroke="currentColor"
                              stroke-width="1.8"
                              stroke-linejoin="round"/>
                        <circle cx="12" cy="10" r="2.5"
                                stroke="currentColor"
                                stroke-width="1.8"/>
                    </svg>

                    <span>
                        {{ $school->address ?: 'Alamat belum tersedia' }}
                    </span>
                </div>

            </div>
        </section>

        <div class="content-grid">

            <section class="card" aria-labelledby="school-info-title">

                <h2 class="card-title" id="school-info-title">
                    <span class="title-icon" aria-hidden="true">🏫</span>
                    Informasi Sekolah
                </h2>

                <div class="info-list">

                    <div class="info-item">
                        <span class="info-label">Jenjang</span>
                        <span class="info-value">{{ $school->level ?: '-' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Status</span>

                        <span class="info-value {{ strtolower($school->status ?? '') === 'negeri' ? 'status-negeri' : (strtolower($school->status ?? '') === 'swasta' ? 'status-swasta' : '') }}">
                            {{ $school->status ?: '-' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Akreditasi</span>

                        <span class="info-value">
                            <span class="accreditation">
                                {{ $school->accreditation ?: '-' }}
                            </span>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Kota / Kabupaten</span>
                        <span class="info-value">{{ $school->city->name ?? '-' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Kecamatan</span>
                        <span class="info-value">{{ $school->district->name ?? '-' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Kelurahan</span>
                        <span class="info-value">{{ $school->village->name ?? '-' }}</span>
                    </div>

                    @if($school->phone)
                        <div class="info-item">
                            <span class="info-label">Telepon</span>
                            <span class="info-value">{{ $school->phone }}</span>
                        </div>
                    @endif

                </div>
            </section>

            <section class="card" aria-labelledby="about-school-title">

                <h2 class="card-title" id="about-school-title">
                    <span class="title-icon" aria-hidden="true">📋</span>
                    Tentang Sekolah
                </h2>

                <div class="description">
                    {{ $school->description ?: 'Informasi deskripsi sekolah belum tersedia.' }}
                </div>

                <h3 class="subheading">Alamat Sekolah</h3>

                <div class="address-box">
                    {{ $school->address ?: 'Alamat sekolah belum tersedia.' }}
                </div>

                @if($school->google_maps || $school->website)
                    <div class="action-links">

                        @if($school->google_maps)
                            <a
                                href="{{ $school->google_maps }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="action-link"
                            >
                                ↗ Buka Google Maps
                            </a>
                        @endif

                        @if($school->website)
                            <a
                                href="{{ preg_match('/^https?:\/\//i', $school->website) ? $school->website : 'https://' . $school->website }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="action-link secondary"
                            >
                                ↗ Website Sekolah
                            </a>
                        @endif

                    </div>
                @endif

            </section>

        </div>

        <section class="map-card" aria-labelledby="map-title">

            <h2 class="card-title" id="map-title">
                <span class="title-icon" aria-hidden="true">📍</span>
                Lokasi Sekolah
            </h2>

            @if($hasCoordinates)

                <p class="map-description">
                    Peta menunjukkan titik lokasi sekolah berdasarkan koordinat yang tersimpan.
                </p>

                <div
                    id="school-map"
                    class="school-map"
                    role="region"
                    aria-label="Peta lokasi {{ $school->name }}"
                ></div>

            @else

                <div class="map-unavailable">
                    Lokasi peta sekolah belum tersedia karena koordinat belum ditambahkan.
                </div>

            @endif

        </section>

    </main>

    <footer class="footer">
        © {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.
    </footer>

    @if($hasCoordinates)

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const latitude = Number(@json($school->latitude));
                const longitude = Number(@json($school->longitude));

                const mapElement = document.getElementById('school-map');

                if (
                    !mapElement ||
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude)
                ) {
                    return;
                }

                const map = L.map(mapElement).setView(
                    [latitude, longitude],
                    16
                );

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                L.marker([latitude, longitude])
                    .addTo(map)
                    .bindPopup(
                        @json($school->name . ' — ' . ($school->address ?: 'Alamat belum tersedia'))
                    );

            });
        </script>

    @endif

</body>
</html>
