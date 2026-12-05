
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteSettings->get('site_name', 'TemuPendidikan') }} - Admin</title>

    @if ($siteSettings->get('site_favicon'))
    <link rel="icon"
          href="{{ asset('storage/' . $siteSettings->get('site_favicon')) }}">
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-800">

    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR DESKTOP --}}
        <aside class="hidden lg:flex lg:w-64 lg:flex-col bg-slate-900 text-white">

            {{-- LOGO WEBSITE --}}
            <div class="flex h-20 items-center gap-3 border-b border-slate-700 px-6">

                @if ($siteSettings->get('site_logo'))
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white">
                        <img src="{{ asset('storage/' . $siteSettings->get('site_logo')) }}"
                             alt="Logo Website"
                             class="h-full w-full object-contain">
                    </div>
                @else
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M7 13v4l5 2.5 5-2.5v-4"/>
                        </svg>
                    </div>
                @endif

                <div class="min-w-0">
                    <h1 class="truncate text-base font-bold tracking-wide">
                        {{ $siteSettings->get('site_name', 'TemuPendidikan') }}
                    </h1>

                    <p class="truncate text-xs text-slate-400">
                        Administrator Panel
                    </p>
                </div>

            </div>

            {{-- NAVIGASI DESKTOP --}}
            <nav class="flex-1 space-y-2 px-4 py-6">

                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Menu Utama
                </p>

                {{-- DASHBOARD --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.dashboard')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 1.7-.06-.06a1.7 1.7 0 00-1.88-.34 1.7 1.7 0 00-1.03 1.56V20h-2.4v-.2a1.7 1.7 0 00-1.03-1.56 1.7 1.7 0 00-1.88.34l-.06.06-1.7-1.7.06-.06A1.7 1.7 0 008.46 15a1.7 1.7 0 00-1.56-1.03H6v-2.4h.9a1.7 1.7 0 001.56-1.03 1.7 1.7 0 00-.34-1.88l-.06-.06 1.7-1.7.06.06a1.7 1.7 0 001.88.34 1.7 1.7 0 001.03-1.56V5h2.4v.74a1.7 1.7 0 001.03 1.56 1.7 1.7 0 001.88-.34l.06-.06 1.7 1.7-.06.06A1.7 1.7 0 0019.4 10c.26.62.87 1.03 1.54 1.03H21v2.4h-.06c-.67 0-1.28.41-1.54 1.03z"/>
                    </svg>

                    Dashboard
                </a>

                {{-- DATA SEKOLAH --}}
                <a href="{{ route('admin.schools.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.schools.*')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 21V5l8-3 8 3v16M2 21h20M9 21v-6h6v6M9 8h.01M15 8h.01M9 11h.01M15 11h.01"/>
                    </svg>

                    Data Sekolah
                </a>

                <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Pengembangan
                </p>

                {{-- DATA PENGGUNA --}}
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.users.*')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 110 8m4 5v-2a4 4 0 00-3-3.87M10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>

                    Data Pengguna
                </a>

                {{-- RIWAYAT AKTIVITAS --}}
                <a href="{{ route('admin.activity-logs.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.activity-logs.*')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    Riwayat Aktivitas
                </a>

                {{-- PERPUSTAKAAN --}}
                <a href="{{ route('admin.libraries.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                   {{ request()->routeIs('admin.libraries.*')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/20'
                        : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5zM7 13v4l5 2.5 5-2.5v-4"/>
                    </svg>

                    <span>Perpustakaan</span>
                </a>

                {{-- PENGATURAN --}}
                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.settings.*')
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    <span>Pengaturan</span>
                </a>

            </nav>

            {{-- INFORMASI ADMIN --}}
            <div class="border-t border-slate-700 p-4">

                <div class="mb-4 flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-500 font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Administrator
                        </p>
                    </div>

                </div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm text-red-300 transition hover:bg-red-500/10 hover:text-red-200">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>

                        Keluar
                    </button>
                </form>

            </div>

        </aside>

        {{-- AREA KONTEN --}}
        <div class="min-w-0 flex-1">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">

                {{-- MOBILE MENU --}}
                <details class="relative lg:hidden">

                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>

                        Menu
                    </summary>

                    <div class="absolute left-0 top-12 z-50 w-64 rounded-xl border border-slate-200 bg-slate-900 p-3 text-white shadow-xl">

                        {{-- DASHBOARD MOBILE --}}
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.dashboard')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 10.5L12 3l9 7.5M5 9v12h14V9M9 21v-7h6v7"/>
                            </svg>

                            Dashboard
                        </a>

                        {{-- DATA SEKOLAH MOBILE --}}
                        <a href="{{ route('admin.schools.index') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.schools.*')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 21V5l8-3 8 3v16M2 21h20M9 21v-6h6v6M9 8h.01M15 8h.01M9 11h.01M15 11h.01"/>
                            </svg>

                            Data Sekolah
                        </a>

                        {{-- DATA PENGGUNA MOBILE --}}
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.users.*')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 110 8m4 5v-2a4 4 0 00-3-3.87M10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>

                            Data Pengguna
                        </a>

                        {{-- RIWAYAT AKTIVITAS MOBILE --}}
                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.activity-logs.*')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                            Riwayat Aktivitas
                        </a>

                        {{-- PERPUSTAKAAN MOBILE --}}
                        <a href="{{ route('admin.libraries.index') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.libraries.*')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5zM7 13v4l5 2.5 5-2.5v-4"/>
                            </svg>

                            Perpustakaan
                        </a>

                        {{-- PENGATURAN MOBILE --}}
                        <a href="{{ route('admin.settings.index') }}"
                           class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                           {{ request()->routeIs('admin.settings.*')
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                            Pengaturan
                        </a>

                        {{-- LOGOUT MOBILE --}}
                        <div class="mt-2 border-t border-slate-700 pt-2">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full rounded-lg px-4 py-3 text-left text-sm text-red-300 hover:bg-slate-800">
                                    Keluar
                                </button>
                            </form>

                        </div>

                    </div>

                </details>

                {{-- IDENTITAS PANEL --}}
                <div>
                    <p class="text-sm font-semibold text-slate-800">
                        Administrator Panel
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $siteSettings->get('site_name', 'TemuPendidikan') }}
                    </p>
                </div>

                {{-- IDENTITAS ADMIN --}}
                <div class="hidden text-right sm:block">

                    <p class="text-sm font-medium text-slate-700">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>

                </div>

            </header>

            {{-- PAGE HEADER --}}
            @isset($header)
                <div class="border-b border-slate-200 bg-white px-4 py-5 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            @endisset

            {{-- PAGE CONTENT --}}
            <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                {{ $slot }}
            </main>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }}
                {{ $siteSettings->get('site_name', 'TemuPendidikan') }}.
                All rights reserved.
            </footer>

        </div>

    </div>

</body>
</html>
