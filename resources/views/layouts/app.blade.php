
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $siteSettings->get('site_name', 'TemuPendidikan');

        $siteTagline = $siteSettings->get(
            'site_tagline',
            'Temukan Informasi Pendidikan dengan Mudah'
        );

        $siteDescription = $siteSettings->get(
            'site_description',
            'Platform informasi pendidikan untuk membantu masyarakat menemukan sekolah dan fasilitas pendidikan.'
        );

        $siteLogo = $siteSettings->get('site_logo');
        $siteFavicon = $siteSettings->get('site_favicon');

        $metaTitle = $siteSettings->get('meta_title') ?: $siteName;

        $metaDescription = $siteSettings->get('meta_description')
            ?: $siteDescription;

        $logoUrl = $siteLogo
            ? asset('storage/' . $siteLogo)
            : null;

        $faviconUrl = $siteFavicon
            ? asset('storage/' . $siteFavicon)
            : null;
    @endphp

    {{-- SEO --}}
    <title>{{ $metaTitle }}</title>

    <meta name="description" content="{{ $metaDescription }}">

    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:url" content="{{ url()->current() }}">

    @if($logoUrl)
        <meta property="og:image" content="{{ $logoUrl }}">
    @endif

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">

    @if($logoUrl)
        <meta name="twitter:image" content="{{ $logoUrl }}">
    @endif

    {{-- FAVICON --}}
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif

    {{-- FONT --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    {{-- FONT AWESOME --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        referrerpolicy="no-referrer"
    >

    {{-- CSS & JAVASCRIPT --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">

        {{-- NAVIGASI --}}
        @include('layouts.navigation')

        {{-- HEADER --}}
        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- KONTEN --}}
        <main>
            {{ $slot }}
        </main>

        {{-- FOOTER --}}
        @include('layouts.footer')

    </div>

    @stack('scripts')
</body>
</html>
