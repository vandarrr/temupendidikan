
@php
    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');

    $siteTagline = $siteSettings->get(
        'site_tagline',
        'Temukan pendidikan di sekitarmu'
    );

    $siteDescription = $siteSettings->get(
        'site_description',
        'TemuPendidikan membantu Anda menemukan informasi sekolah dan perpustakaan.'
    );

    $siteFavicon = $siteSettings->get('site_favicon');

    $metaTitle = $siteSettings->get('meta_title', $siteName);

    $metaDescription = $siteSettings->get(
        'meta_description',
        $siteDescription
    );
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ strtoupper($level) }} | {{ $siteName }}</title>

    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif

    @if ($siteFavicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- NAVBAR -->

    <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-xl text-white">
                    🎓
                </div>

                <div>

                    <h1 class="text-lg font-bold">
                        {{ $siteName }}
                    </h1>

                    <p class="hidden text-xs text-slate-400 sm:block">
                        {{ $siteTagline }}
                    </p>

                </div>

            </a>

            <a href="{{ route('dashboard') }}"
               class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">

                ← Kembali

            </a>

        </div>

    </nav>


    <!-- HEADER -->

    <section class="bg-white">

        <div class="mx-auto max-w-7xl px-6 py-12">

            <div class="max-w-3xl">

                <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600">

                    🏫

                    {{ strtoupper($level) }}

                </div>

                <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">

                    {{ $levelName }}

                    <span class="text-blue-600">
                        di Sekitarmu
                    </span>

                </h1>

                <p class="mt-5 text-lg leading-8 text-slate-600">

                    Temukan {{ strtolower($levelName) }}
                    berdasarkan kota dan kecamatan
                    yang kamu pilih.

                </p>

            </div>

        </div>

    </section>


    <!-- FILTER -->

    <section class="bg-slate-50 py-10">

        <div class="mx-auto max-w-7xl px-6">

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <div>

                    <h2 class="text-xl font-bold text-slate-900">
                        Cari {{ $levelName }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pilih lokasi untuk melihat sekolah yang tersedia.
                    </p>

                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-3">

                    <!-- KOTA -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Kota / Kabupaten
                        </label>

                        <select
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                            <option selected>
                                Semua Kota / Kabupaten
                            </option>

                            <option>
                                Depok
                            </option>

                            <option>
                                Bogor
                            </option>

                            <option>
                                Bekasi
                            </option>

                        </select>

                    </div>


                    <!-- KECAMATAN -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Kecamatan
                        </label>

                        <select
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                            <option selected>
                                Semua Kecamatan
                            </option>

                            <option>
                                Beji
                            </option>

                            <option>
                                Pancoran Mas
                            </option>

                            <option>
                                Sukmajaya
                            </option>

                            <option>
                                Cimanggis
                            </option>

                        </select>

                    </div>


                    <!-- BUTTON -->

                    <div class="flex items-end">

                        <button
                            type="button"
                            class="w-full rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white transition hover:bg-blue-700">

                            🔎

                            <span class="ml-2">
                                Cari {{ strtoupper($level) }}
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- RESULT -->

    <section class="py-12">

        <div class="mx-auto max-w-7xl px-6">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                <div>

                    <p class="text-sm font-semibold text-blue-600">
                        HASIL PENCARIAN
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-slate-900">

                        {{ $levelName }}

                    </h2>

                </div>

                <p class="text-sm text-slate-500">
                    Menampilkan contoh data
                </p>

            </div>


            <!-- SCHOOL CARDS -->

            <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-3">


                <!-- CARD 1 -->

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="flex h-44 items-center justify-center bg-slate-100 text-6xl">
                        🏫
                    </div>

                    <div class="p-6">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                                    {{ strtoupper($level) }}
                                </p>

                                <h3 class="mt-1 text-lg font-bold text-slate-900">
                                    Contoh {{ $levelName }}
                                </h3>

                            </div>

                            <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-600">
                                A
                            </span>

                        </div>

                        <div class="mt-5 space-y-2 text-sm text-slate-500">

                            <p>
                                📍 Beji, Depok
                            </p>

                            <p>
                                ⭐ Akreditasi A
                            </p>

                        </div>

                        <a
                            href="{{ route('pendidikan.show', [$level, 1]) }}"
                            class="mt-6 block rounded-xl bg-blue-50 px-4 py-3 text-center text-sm font-semibold text-blue-600 transition hover:bg-blue-600 hover:text-white">

                            Lihat Detail

                            <span class="ml-1">
                                →
                            </span>

                        </a>

                    </div>

                </div>


                <!-- CARD 2 -->

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="flex h-44 items-center justify-center bg-slate-100 text-6xl">
                        🏫
                    </div>

                    <div class="p-6">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                                    {{ strtoupper($level) }}
                                </p>

                                <h3 class="mt-1 text-lg font-bold text-slate-900">
                                    {{ $levelName }} Contoh 2
                                </h3>

                            </div>

                            <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-600">
                                A
                            </span>

                        </div>

                        <div class="mt-5 space-y-2 text-sm text-slate-500">

                            <p>
                                📍 Pancoran Mas, Depok
                            </p>

                            <p>
                                ⭐ Akreditasi A
                            </p>

                        </div>

                        <a
                            href="{{ route('pendidikan.show', [$level, 2]) }}"
                            class="mt-6 block rounded-xl bg-blue-50 px-4 py-3 text-center text-sm font-semibold text-blue-600 transition hover:bg-blue-600 hover:text-white">

                            Lihat Detail

                            <span class="ml-1">
                                →
                            </span>

                        </a>

                    </div>

                </div>


                <!-- CARD 3 -->

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="flex h-44 items-center justify-center bg-slate-100 text-6xl">
                        🏫
                    </div>

                    <div class="p-6">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                                    {{ strtoupper($level) }}
                                </p>

                                <h3 class="mt-1 text-lg font-bold text-slate-900">
                                    {{ $levelName }} Contoh 3
                                </h3>

                            </div>

                            <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-600">
                                B
                            </span>

                        </div>

                        <div class="mt-5 space-y-2 text-sm text-slate-500">

                            <p>
                                📍 Sukmajaya, Depok
                            </p>

                            <p>
                                ⭐ Akreditasi B
                            </p>

                        </div>

                        <a
                            href="{{ route('pendidikan.show', [$level, 3]) }}"
                            class="mt-6 block rounded-xl bg-blue-50 px-4 py-3 text-center text-sm font-semibold text-blue-600 transition hover:bg-blue-600 hover:text-white">

                            Lihat Detail

                            <span class="ml-1">
                                →
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="border-t border-slate-200 bg-white">

        <div class="mx-auto max-w-7xl px-6 py-8">

            <p class="text-center text-sm text-slate-500">

                © {{ date('Y') }} {{ $siteName }}.
                {{ $siteTagline }}.

            </p>

        </div>

    </footer>

</body>
</html>
