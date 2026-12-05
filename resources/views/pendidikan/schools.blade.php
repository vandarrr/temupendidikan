
<!DOCTYPE html>
<html lang="id">

@php
    /*
    |--------------------------------------------------------------------------
    | Pengaturan Website
    |--------------------------------------------------------------------------
    */

    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');
    $siteTagline = $siteSettings->get(
        'site_tagline',
        'Temukan pendidikan di sekitarmu'
    );
    $siteDescription = $siteSettings->get(
        'site_description',
        'Temukan informasi sekolah berdasarkan jenjang dan lokasi melalui TemuPendidikan.'
    );
    $siteLogo = $siteSettings->get('site_logo');
    $siteFavicon = $siteSettings->get('site_favicon');

    $metaTitle = $siteSettings->get('meta_title', $siteName);
    $metaDescription = $siteSettings->get(
        'meta_description',
        $siteDescription
    );

    $brandName = $siteName;
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#3156d9">

    <title>
        {{ isset($levelName) ? $levelName : 'Daftar Sekolah' }}
        - {{ $metaTitle }}
    </title>

    @if($siteFavicon)
        <link rel="icon" type="image/png"
              href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #3156d9;
            --primary-dark: #2445bd;
            --ink: #172033;
            --muted: #64748b;
            --line: #e7ebf2;
            --surface: #ffffff;
            --page: #f6f8fc;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--page);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        .site-nav {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid rgba(226,232,240,.9);
            backdrop-filter: blur(16px);
        }

        .nav-inner,
        .page-wrap,
        .footer-inner {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
        }

        .nav-inner {
            min-height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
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
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, #3156d9, #687df0);
            box-shadow: 0 8px 18px rgba(49,86,217,.22);
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
            background: #fff;
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .brand-name span {
            color: var(--primary);
        }

        .back-link {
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

        .back-link:hover {
            color: var(--primary);
            background: #eef2ff;
            border-color: #dbe3ff;
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            padding: 54px 0 58px;
            color: #fff;
            background: linear-gradient(
                115deg,
                #172d68 0%,
                #284db4 58%,
                #4266d7 100%
            );
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::before {
            width: 360px;
            height: 360px;
            right: -90px;
            top: -190px;
            border: 1px solid rgba(255,255,255,.16);
            box-shadow:
                0 0 0 34px rgba(255,255,255,.035),
                0 0 0 70px rgba(255,255,255,.025);
        }

        .hero::after {
            width: 220px;
            height: 220px;
            left: 42%;
            bottom: -180px;
            background: rgba(255,255,255,.07);
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1160px, calc(100% - 40px));
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .hero-copy {
            max-width: 720px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 999px;
            background: rgba(255,255,255,.1);
            color: #e5edff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero h1 {
            margin: 17px 0 10px;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.15;
            letter-spacing: -1.3px;
            font-weight: 800;
        }

        .hero p {
            max-width: 620px;
            margin: 0;
            color: #dbe6ff;
            font-size: 15px;
            line-height: 1.8;
        }

        .hero-count {
            flex: 0 0 auto;
            min-width: 145px;
            padding: 18px 22px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 18px;
            background: rgba(255,255,255,.11);
            backdrop-filter: blur(10px);
        }

        .hero-count strong {
            display: block;
            font-size: 30px;
            line-height: 1.15;
        }

        .hero-count span {
            display: block;
            margin-top: 5px;
            color: #dbe6ff;
            font-size: 12px;
        }

        /* SEARCH */

        .page-wrap {
            padding: 34px 0 68px;
        }

        .search-panel {
            position: relative;
            padding: 23px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 12px 32px rgba(15,23,42,.055);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 18px;
        }

        .panel-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: var(--primary);
            background: #eef2ff;
        }

        .panel-icon svg {
            width: 19px;
            height: 19px;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
        }

        .panel-heading p {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1.5fr repeat(4, 1fr) auto;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            min-width: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
        }

        .form-control {
            width: 100%;
            height: 45px;
            padding: 0 12px;
            border: 1px solid #dce3ed;
            border-radius: 10px;
            outline: none;
            color: #273449;
            background: #fff;
            font-size: 12px;
            transition: .2s ease;
        }

        .form-control:focus {
            border-color: #7891ef;
            box-shadow: 0 0 0 3px rgba(49,86,217,.10);
        }

        .form-control:disabled {
            color: #94a3b8;
            background: #f8fafc;
            cursor: not-allowed;
        }

        .form-control::placeholder {
            color: #9aa6b7;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .filter-button,
        .reset-button {
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s ease;
        }

        .filter-button {
            border: 1px solid var(--primary);
            color: #fff;
            background: var(--primary);
            cursor: pointer;
        }

        .filter-button:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .reset-button {
            border: 1px solid var(--line);
            color: #64748b;
            background: #fff;
        }

        .reset-button:hover {
            color: var(--primary);
            background: #f5f7ff;
        }

        /* GPS NOTICE */

        .location-notice {
            margin-top: 14px;
            padding: 11px 13px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            color: #1d4ed8;
            background: #eff6ff;
            font-size: 12px;
        }

        .location-notice strong {
            font-weight: 800;
        }

        /* RESULTS */

        .results-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin: 34px 0 16px;
        }

        .section-kicker {
            margin: 0 0 4px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.3px;
        }

        .results-head h2 {
            margin: 0;
            color: var(--ink);
            font-size: 23px;
            letter-spacing: -.5px;
        }

        .results-note {
            color: var(--muted);
            font-size: 12px;
        }

        .school-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        /* SCHOOL CARD */

        .school-card {
            min-width: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--line);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(15,23,42,.035);
            transition:
                transform .22s ease,
                box-shadow .22s ease,
                border-color .22s ease;
        }

        .school-card:hover {
            transform: translateY(-4px);
            border-color: #cbd7ff;
            box-shadow: 0 14px 28px rgba(25,48,105,.10);
        }

        /* PHOTO */

        .school-photo {
            position: relative;
            width: 100%;
            height: 190px;
            overflow: hidden;
            background: #e9eef8;
        }

        .school-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .school-card:hover .school-photo img {
            transform: scale(1.045);
        }

        .school-photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #8293b3;
            background: linear-gradient(135deg, #edf2fc, #e3eafa);
        }

        .school-photo-placeholder svg {
            width: 54px;
            height: 54px;
            opacity: .8;
        }

        .school-photo-placeholder span {
            font-size: 11px;
            font-weight: 700;
        }

        .school-photo-level {
            position: absolute;
            top: 13px;
            left: 13px;
            padding: 6px 11px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 999px;
            color: #2445bd;
            background: rgba(255,255,255,.94);
            font-size: 10px;
            font-weight: 900;
            box-shadow: 0 3px 10px rgba(15,23,42,.08);
        }

        /* CARD CONTENT */

        .school-card-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 19px;
        }

        .school-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .school-name {
            margin: 0;
            color: #172033;
            font-size: 16px;
            line-height: 1.45;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .accreditation-wrap {
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .accreditation {
            min-width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            padding: 0 8px;
            border-radius: 10px;
            color: #93620c;
            background: #fff7df;
            font-size: 13px;
            font-weight: 900;
        }

        .accreditation-label {
            color: #94a3b8;
            font-size: 9px;
        }

        .school-address {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 14px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.65;
        }

        .school-address svg {
            flex: 0 0 auto;
            width: 16px;
            height: 16px;
            margin-top: 2px;
            color: #8191ad;
        }

        /* JARAK SEKOLAH */

        .school-distance {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            margin-top: 11px;
            padding: 6px 10px;
            border-radius: 8px;
            color: #2563a8;
            background: #eff6ff;
            font-size: 11px;
            font-weight: 800;
        }

        .school-distance svg {
            width: 14px;
            height: 14px;
            flex: 0 0 auto;
        }

        .school-card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #f0f2f6;
            margin-top: 18px;
        }

        .school-meta {
            color: #94a3b8;
            font-size: 10px;
        }

        .detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 9px;
            color: #fff;
            background: var(--primary);
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .detail-button:hover {
            background: var(--primary-dark);
            transform: translateX(2px);
        }

        .detail-button svg {
            width: 14px;
            height: 14px;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 58px 24px;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
            text-align: center;
            background: #fff;
        }

        .empty-icon {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 18px;
            color: #3156d9;
            background: #eef2ff;
        }

        .empty-icon svg {
            width: 29px;
            height: 29px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            font-size: 19px;
        }

        .empty-state p {
            max-width: 440px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* FOOTER */

        .site-footer {
            border-top: 1px solid var(--line);
            background: #fff;
        }

        .footer-inner {
            padding: 22px 0;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: 1 / -1;
            }

            .filter-button,
            .reset-button {
                flex: 1;
            }

            .school-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .nav-inner,
            .page-wrap,
            .footer-inner,
            .hero-inner {
                width: min(100% - 30px, 600px);
            }

            .nav-inner {
                min-height: 66px;
            }

            .brand {
                font-size: 17px;
            }

            .brand-mark {
                width: 38px;
                height: 38px;
            }

            .hero {
                padding: 39px 0 48px;
            }

            .hero-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 22px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 13px;
            }

            .hero-count {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
                padding: 11px 15px;
                text-align: left;
            }

            .hero-count strong {
                font-size: 23px;
            }

            .hero-count span {
                margin: 0;
            }

            .page-wrap {
                padding-top: 22px;
            }

            .search-panel {
                padding: 17px;
                border-radius: 15px;
            }

            .results-head {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
                margin-top: 27px;
            }
        }

        @media (max-width: 560px) {
            .school-list {
                grid-template-columns: 1fr;
            }

            .school-photo {
                height: 205px;
            }
        }

        @media (max-width: 480px) {
            .nav-inner,
            .page-wrap,
            .footer-inner,
            .hero-inner {
                width: calc(100% - 26px);
            }

            .back-link {
                padding: 9px 11px;
                font-size: 11px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
                flex-direction: column;
            }

            .school-card-content {
                padding: 16px;
            }

            .school-card-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-button {
                width: 100%;
            }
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

    <!-- NAVBAR -->

    <nav class="site-nav">
        <div class="nav-inner">

            <a href="{{ route('dashboard') }}"
               class="brand"
               aria-label="{{ $siteName }} - Dashboard">

                <span class="brand-mark" aria-hidden="true">
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}"
                             alt="Logo {{ $siteName }}">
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

                <span class="brand-name">
                    {{ $brandName }}
                </span>
            </a>

            <a href="{{ route('dashboard') }}" class="back-link">
                <span aria-hidden="true">←</span>
                Kembali ke Dashboard
            </a>

        </div>
    </nav>

    <!-- HERO -->

    <section class="hero">
        <div class="hero-inner">

            <div class="hero-copy">
                <span class="eyebrow">✦ DIREKTORI PENDIDIKAN</span>

                <h1>
                    {{ isset($levelName) ? $levelName : 'Temukan Sekolah' }}
                </h1>

                <p>
                    @if(isset($levelName))
                        Temukan {{ strtolower($levelName) }}
                        yang sesuai dengan lokasi dan kebutuhan Anda.
                    @else
                        {{ $siteDescription }}
                    @endif
                </p>
            </div>

            <div class="hero-count">
                <strong>{{ $schools->count() }}</strong>
                <span>Sekolah ditemukan</span>
            </div>

        </div>
    </section>

    <!-- MAIN -->

    <main class="page-wrap">

        <!-- FILTER PENCARIAN -->

        <section class="search-panel" aria-labelledby="search-title">

            <div class="panel-heading">

                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="10.8" cy="10.8" r="6.8"
                                stroke="currentColor"
                                stroke-width="1.8"/>
                        <path d="m16 16 4.5 4.5"
                              stroke="currentColor"
                              stroke-width="1.8"
                              stroke-linecap="round"/>
                    </svg>
                </span>

                <div>
                    <h2 id="search-title">Temukan sekolah</h2>
                    <p>Gunakan pencarian dan filter lokasi untuk mempersempit hasil.</p>
                </div>

            </div>

            <form
                action="{{ url()->current() }}"
                method="GET"
                class="filter-form"
                id="schoolFilterForm"
            >

                <!-- KOORDINAT GPS PENGGUNA -->

                <input
                    type="hidden"
                    name="user_latitude"
                    id="user_latitude"
                    value="{{ $hasUserLocation ? $userLatitude : '' }}"
                >

                <input
                    type="hidden"
                    name="user_longitude"
                    id="user_longitude"
                    value="{{ $hasUserLocation ? $userLongitude : '' }}"
                >

                <!-- PENCARIAN -->

                <div class="form-group">
                    <label class="form-label" for="search">
                        Nama sekolah atau alamat
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Contoh: SD Negeri, Depok..."
                        value="{{ request('search') }}"
                    >
                </div>

                <!-- KOTA -->

                <div class="form-group">
                    <label class="form-label" for="city_id">
                        Kota / Kabupaten
                    </label>

                    <select name="city_id" id="city_id" class="form-control">
                        <option value="">Semua Kota</option>

                        @foreach($cities ?? [] as $city)
                            <option
                                value="{{ $city->id }}"
                                {{ request('city_id') == $city->id ? 'selected' : '' }}
                            >
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- KECAMATAN -->

                <div class="form-group">
                    <label class="form-label" for="district_id">
                        Kecamatan
                    </label>

                    <select
                        name="district_id"
                        id="district_id"
                        class="form-control"
                        {{ request('city_id') ? '' : 'disabled' }}
                    >
                        <option value="">
                            {{ request('city_id') ? 'Semua Kecamatan' : 'Pilih kota terlebih dahulu' }}
                        </option>

                        @foreach($districts ?? [] as $district)
                            <option
                                value="{{ $district->id }}"
                                {{ (string) request('district_id') === (string) $district->id ? 'selected' : '' }}
                            >
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- KELURAHAN -->

                <div class="form-group">
                    <label class="form-label" for="village_id">
                        Kelurahan
                    </label>

                    <select
                        name="village_id"
                        id="village_id"
                        class="form-control"
                        {{ request('district_id') ? '' : 'disabled' }}
                    >
                        <option value="">
                            {{ request('district_id') ? 'Semua Kelurahan' : 'Pilih kecamatan terlebih dahulu' }}
                        </option>

                        @foreach($villages ?? [] as $village)
                            <option
                                value="{{ $village->id }}"
                                {{ (string) request('village_id') === (string) $village->id ? 'selected' : '' }}
                            >
                                {{ $village->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- PENGURUTAN -->

                <div class="form-group">
                    <label class="form-label" for="sort">
                        Urutkan Sekolah
                    </label>

                    <select name="sort" id="sort" class="form-control">
                        <option
                            value="latest"
                            {{ $sort === 'latest' ? 'selected' : '' }}
                        >
                            Terbaru
                        </option>

                        <option
                            value="nearest"
                            {{ $sort === 'nearest' ? 'selected' : '' }}
                        >
                            Terdekat
                        </option>
                    </select>
                </div>

                <!-- TOMBOL FILTER -->

                <div class="filter-actions">

                    <button type="submit" class="filter-button">
                        <span aria-hidden="true">⌕</span>
                        Terapkan
                    </button>

                    @if(request()->hasAny([
                        'search',
                        'city_id',
                        'district_id',
                        'village_id',
                        'sort'
                    ]))
                        <a href="{{ url()->current() }}" class="reset-button">
                            Reset
                        </a>
                    @endif

                </div>

            </form>

            <!-- INFORMASI GPS -->

            @if($locationMissing)
                <div class="location-notice">
                    Lokasi GPS belum tersedia. Silakan pilih Terdekat
                    dan izinkan akses lokasi pada browser.
                </div>
            @endif

            @if($sort === 'nearest' && $hasUserLocation)
                <div class="location-notice">
                    <strong>Lokasi berhasil ditemukan.</strong>
                    Sekolah diurutkan berdasarkan jarak dari posisi Anda.
                </div>
            @endif

        </section>

        <!-- HASIL PENCARIAN -->

        <section aria-labelledby="results-title">

            <div class="results-head">

                <div>
                    <p class="section-kicker">HASIL PENCARIAN</p>

                    <h2 id="results-title">
                        {{ isset($levelName) ? $levelName : 'Daftar Sekolah' }}
                    </h2>
                </div>

                <span class="results-note">
                    {{ $schools->count() }} data sekolah ditampilkan
                </span>

            </div>

            @if($schools->count() > 0)

                <div class="school-list">

                    @foreach($schools as $school)

                        <article class="school-card">

                            <!-- FOTO SEKOLAH -->

                            <div class="school-photo">

                                @if(!empty($school->photo))

                                    <img
                                        src="{{ asset('storage/' . $school->photo) }}"
                                        alt="Foto {{ $school->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="school-photo-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <path d="M3 21h18M5 21V8l7-5 7 5v13"
                                                  stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                            <path d="M9 21v-6h6v6M9 10h.01M15 10h.01"
                                                  stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-linecap="round"/>
                                        </svg>

                                        <span>Foto belum tersedia</span>
                                    </div>

                                @endif

                                <span class="school-photo-level">
                                    {{ $school->level }}
                                </span>

                            </div>

                            <!-- INFORMASI SEKOLAH -->

                            <div class="school-card-content">

                                <div class="school-card-top">

                                    <div>
                                        <h3 class="school-name">
                                            {{ $school->name }}
                                        </h3>
                                    </div>

                                    <div class="accreditation-wrap">

                                        <span class="accreditation">
                                            {{ $school->accreditation ?: '—' }}
                                        </span>

                                        <span class="accreditation-label">
                                            Akreditasi
                                        </span>

                                    </div>

                                </div>

                                <!-- ALAMAT -->

                                <div class="school-address">

                                    <svg viewBox="0 0 24 24" fill="none"
                                         aria-hidden="true">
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

                                <!-- JARAK DARI GPS PENGGUNA -->

                                @if(
                                    $sort === 'nearest' &&
                                    isset($school->distance_km) &&
                                    $school->distance_km !== null
                                )
                                    <div class="school-distance">

                                        <svg viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <path
                                                d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linejoin="round"
                                            />
                                            <circle
                                                cx="12"
                                                cy="10"
                                                r="2.5"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                            />
                                        </svg>

                                        <span>
                                            @if($school->distance_km < 1)
                                                {{ number_format($school->distance_km * 1000, 0, ',', '.') }}
                                                meter dari Anda
                                            @else
                                                {{ number_format($school->distance_km, 1, ',', '.') }}
                                                km dari Anda
                                            @endif
                                        </span>

                                    </div>
                                @endif

                                <!-- TOMBOL DETAIL -->

                                <div class="school-card-bottom">

                                    <span class="school-meta">
                                        Informasi profil sekolah
                                    </span>

                                    <a
                                        href="{{ route('pendidikan.school.detail', $school) }}"
                                        class="detail-button"
                                    >
                                        Lihat Detail

                                        <svg viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <path d="M5 12h14m-6-6 6 6-6 6"
                                                  stroke="currentColor"
                                                  stroke-width="1.8"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

                <!-- PAGINATION -->

                @if(method_exists($schools, 'links'))
                    <div class="mt-8">
                        {{ $schools->links() }}
                    </div>
                @endif

            @else

                <!-- DATA KOSONG -->

                <div class="empty-state">

                    <div class="empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"
                                  stroke="currentColor"
                                  stroke-width="1.7"
                                  stroke-linejoin="round"/>
                            <path d="M6 11v5c3.7 2.5 8.3 2.5 12 0v-5"
                                  stroke="currentColor"
                                  stroke-width="1.7"
                                  stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h3>Sekolah tidak ditemukan</h3>

                    <p>
                        Belum ada sekolah yang sesuai dengan kata kunci
                        atau filter yang Anda pilih. Coba ubah pencarian
                        atau hapus beberapa filter.
                    </p>

                </div>

            @endif

        </section>

    </main>

    <!-- FILTER KOTA, KECAMATAN, DAN KELURAHAN -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const citySelect = document.getElementById('city_id');
            const districtSelect = document.getElementById('district_id');
            const villageSelect = document.getElementById('village_id');

            if (!citySelect || !districtSelect || !villageSelect) return;

            const setPlaceholder = (select, text, disabled = false) => {
                select.innerHTML = '';

                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;

                select.appendChild(option);
                select.disabled = disabled;
            };

            const addOptions = (select, rows, placeholder) => {
                setPlaceholder(select, placeholder, false);

                rows.forEach(row => {
                    const option = document.createElement('option');
                    option.value = row.id;
                    option.textContent = row.name;
                    select.appendChild(option);
                });
            };

            const fetchRows = async (url) => {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Permintaan data lokasi gagal.');
                }

                return response.json();
            };

            citySelect.addEventListener('change', async () => {
                const cityId = citySelect.value;

                setPlaceholder(
                    districtSelect,
                    cityId
                        ? 'Memuat kecamatan...'
                        : 'Pilih kota terlebih dahulu',
                    true
                );

                setPlaceholder(
                    villageSelect,
                    'Pilih kecamatan terlebih dahulu',
                    true
                );

                if (!cityId) return;

                try {
                    const rows = await fetchRows(
                        `/locations/cities/${encodeURIComponent(cityId)}/districts`
                    );

                    addOptions(
                        districtSelect,
                        rows,
                        'Semua Kecamatan'
                    );

                } catch (error) {
                    setPlaceholder(
                        districtSelect,
                        'Gagal memuat kecamatan',
                        true
                    );

                    console.error(error);
                }
            });

            districtSelect.addEventListener('change', async () => {
                const districtId = districtSelect.value;

                setPlaceholder(
                    villageSelect,
                    districtId
                        ? 'Memuat kelurahan...'
                        : 'Pilih kecamatan terlebih dahulu',
                    true
                );

                if (!districtId) return;

                try {
                    const rows = await fetchRows(
                        `/locations/districts/${encodeURIComponent(districtId)}/villages`
                    );

                    addOptions(
                        villageSelect,
                        rows,
                        'Semua Kelurahan'
                    );

                } catch (error) {
                    setPlaceholder(
                        villageSelect,
                        'Gagal memuat kelurahan',
                        true
                    );

                    console.error(error);
                }
            });
        });
    </script>

    <!-- GPS DAN PENGURUTAN TERDEKAT -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('schoolFilterForm');
            const sortSelect = document.getElementById('sort');
            const latitudeInput = document.getElementById('user_latitude');
            const longitudeInput = document.getElementById('user_longitude');

            if (
                !form ||
                !sortSelect ||
                !latitudeInput ||
                !longitudeInput
            ) {
                return;
            }

            let requestingLocation = false;

            function requestUserLocation() {
                if (requestingLocation) {
                    return;
                }

                // Koordinat sudah tersedia, langsung kirim form.
                if (
                    latitudeInput.value &&
                    longitudeInput.value
                ) {
                    form.submit();
                    return;
                }

                if (!navigator.geolocation) {
                    alert(
                        'Browser Anda tidak mendukung fitur lokasi GPS.'
                    );

                    sortSelect.value = 'latest';
                    return;
                }

                requestingLocation = true;

                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        latitudeInput.value =
                            position.coords.latitude;

                        longitudeInput.value =
                            position.coords.longitude;

                        requestingLocation = false;

                        form.submit();
                    },

                    function (error) {
                        requestingLocation = false;

                        latitudeInput.value = '';
                        longitudeInput.value = '';

                        sortSelect.value = 'latest';

                        if (
                            error.code ===
                            error.PERMISSION_DENIED
                        ) {
                            alert(
                                'Akses lokasi ditolak. Izinkan akses lokasi pada browser untuk menggunakan fitur Terdekat.'
                            );
                        } else if (
                            error.code ===
                            error.POSITION_UNAVAILABLE
                        ) {
                            alert(
                                'Lokasi Anda tidak dapat ditemukan.'
                            );
                        } else if (
                            error.code ===
                            error.TIMEOUT
                        ) {
                            alert(
                                'Permintaan lokasi terlalu lama. Silakan coba lagi.'
                            );
                        } else {
                            alert(
                                'Terjadi kesalahan saat mengambil lokasi.'
                            );
                        }
                    },

                    {
                        enableHighAccuracy: true,
                        timeout: 15000,
                        maximumAge: 60000
                    }
                );
            }

            // Ketika pengguna memilih Terdekat.
            sortSelect.addEventListener('change', function () {
                if (this.value === 'nearest') {
                    requestUserLocation();
                }
            });

            // Validasi sebelum form dikirim.
            form.addEventListener('submit', function (event) {
                if (
                    sortSelect.value === 'nearest' &&
                    (
                        !latitudeInput.value ||
                        !longitudeInput.value
                    )
                ) {
                    event.preventDefault();
                    requestUserLocation();
                }
            });
        });
    </script>

    <!-- FOOTER -->

    <footer class="site-footer">
        <div class="footer-inner">
            © {{ date('Y') }} {{ $siteName }}.
            Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>
