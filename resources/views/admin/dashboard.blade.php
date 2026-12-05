
<x-admin-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold tracking-tight text-slate-800">
                Dashboard Admin
            </h2>
            <p class="text-sm text-slate-500">
                Kelola dan pantau seluruh data TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl space-y-7 px-4 py-7 sm:px-6 lg:px-8">

            {{-- WELCOME --}}
            <section class="flex flex-col justify-between gap-5 rounded-2xl bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-600 p-6 text-white shadow-lg sm:flex-row sm:items-center sm:p-8">
                <div>
                    <div class="mb-3 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-indigo-50">
                        ADMINISTRATOR PANEL
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                        Selamat Datang, {{ Auth::user()->name }}
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-indigo-100">
                        Pantau data sekolah, pengguna, dan perpustakaan dalam satu halaman.
                    </p>
                </div>

                <a
                    href="{{ route('admin.schools.create') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                >
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Sekolah
                </a>
            </section>


            {{-- STATISTIK UTAMA --}}
            <section>
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Ringkasan Data
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi jumlah data yang tersimpan dalam sistem.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                    {{-- TOTAL SEKOLAH --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Sekolah
                                </p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">
                                    Seluruh jenjang pendidikan
                                </p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- SEKOLAH NEGERI --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Sekolah Negeri
                                </p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalPublicSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">
                                    Status negeri
                                </p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- SEKOLAH SWASTA --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Sekolah Swasta
                                </p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalPrivateSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">
                                    Status swasta
                                </p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- TOTAL PENGGUNA --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Pengguna
                                </p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalUsers }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">
                                    Pengguna terdaftar
                                </p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition group-hover:bg-purple-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-8a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- TOTAL PERPUSTAKAAN --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Perpustakaan
                                </p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalLibraries }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">
                                    Perpustakaan terdaftar
                                </p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600 transition group-hover:bg-teal-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            {{-- DISTRIBUSI DAN STATUS SEKOLAH --}}
            <section class="grid grid-cols-1 gap-5 lg:grid-cols-3">

                {{-- DISTRIBUSI JENJANG --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-800">
                            Distribusi Sekolah
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Jumlah sekolah berdasarkan jenjang pendidikan.
                        </p>
                    </div>

                    @php
                        $levels = [
                            ['label' => 'TK / Sederajat', 'total' => $totalTK, 'color' => 'bg-pink-500'],
                            ['label' => 'SD / Sederajat', 'total' => $totalSD, 'color' => 'bg-blue-500'],
                            ['label' => 'SMP / Sederajat', 'total' => $totalSMP, 'color' => 'bg-green-500'],
                            ['label' => 'SMA / Sederajat', 'total' => $totalSMA, 'color' => 'bg-amber-500'],
                            ['label' => 'SMK', 'total' => $totalSMK, 'color' => 'bg-orange-500'],
                            ['label' => 'Universitas', 'total' => $totalUniversitas, 'color' => 'bg-purple-500'],
                        ]
                    @endphp

                    <div class="space-y-5">
                        @foreach ($levels as $level)
                            @php
                                $percentage = $totalSchools > 0
                                    ? ($level['total'] / $totalSchools) * 100
                                    : 0;
                            @endphp

                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-700">
                                        {{ $level['label'] }}
                                    </span>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-slate-400">
                                            {{ number_format($percentage, 1) }}%
                                        </span>
                                        <span class="min-w-5 text-right text-sm font-bold text-slate-800">
                                            {{ $level['total'] }}
                                        </span>
                                    </div>
                                </div>

                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div
                                        class="{{ $level['color'] }} h-full rounded-full transition-all duration-500"
                                        style="width: {{ $percentage }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                {{-- STATUS SEKOLAH --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-800">
                            Status Sekolah
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Perbandingan sekolah negeri dan swasta.
                        </p>
                    </div>

                    <div class="space-y-4">

                        <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-blue-700">
                                        Negeri
                                    </p>
                                    <p class="mt-1 text-2xl font-bold text-blue-900">
                                        {{ $totalPublicSchools }}
                                    </p>
                                </div>

                                <span class="rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-blue-700">
                                    {{ $totalSchools > 0 ? round(($totalPublicSchools / $totalSchools) * 100) : 0 }}%
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-emerald-700">
                                        Swasta
                                    </p>
                                    <p class="mt-1 text-2xl font-bold text-emerald-900">
                                        {{ $totalPrivateSchools }}
                                    </p>
                                </div>

                                <span class="rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    {{ $totalSchools > 0 ? round(($totalPrivateSchools / $totalSchools) * 100) : 0 }}%
                                </span>
                            </div>
                        </div>

                    </div>

                    <a
                        href="{{ route('admin.schools.index') }}"
                        class="mt-5 inline-flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                    >
                        Lihat Semua Sekolah
                        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

            </section>


            {{-- SEKOLAH TERBARU --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Sekolah Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Data sekolah yang terakhir ditambahkan.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.schools.index') }}"
                        class="inline-flex items-center text-sm font-semibold text-indigo-600 transition hover:text-indigo-800"
                    >
                        Lihat Semua
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                @if ($recentSchools->count())
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentSchools as $school)
                            <div class="flex flex-col gap-4 px-6 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex min-w-0 items-center gap-4">
                                    @if ($school->photo)
                                        <img
                                            src="{{ asset('storage/' . $school->photo) }}"
                                            alt="{{ $school->name }}"
                                            class="h-12 w-12 shrink-0 rounded-xl border border-slate-100 object-cover"
                                        >
                                    @else
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-slate-800">
                                            {{ $school->name }}
                                        </h3>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $school->level }}
                                            <span class="mx-1">•</span>
                                            {{ $school->status }}

                                            @if ($school->district)
                                                <span class="mx-1">•</span>
                                                {{ $school->district->name }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('admin.schools.show', $school) }}"
                                    class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                >
                                    Lihat Detail
                                </a>

                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                            </svg>
                        </div>

                        <h3 class="mt-3 text-sm font-semibold text-slate-800">
                            Belum ada data sekolah
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Tambahkan sekolah pertama melalui tombol berikut.
                        </p>

                        <a
                            href="{{ route('admin.schools.create') }}"
                            class="mt-5 inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Tambah Sekolah
                        </a>
                    </div>
                @endif

            </section>


            {{-- PERPUSTAKAAN TERBARU --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Perpustakaan Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Data perpustakaan yang terakhir ditambahkan.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.libraries.index') }}"
                        class="inline-flex items-center text-sm font-semibold text-indigo-600 transition hover:text-indigo-800"
                    >
                        Lihat Semua
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                @if ($recentLibraries->count())
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentLibraries as $library)
                            <div class="flex flex-col gap-4 px-6 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex min-w-0 items-center gap-4">
                                    @if ($library->photo)
                                        <img
                                            src="{{ asset('storage/' . $library->photo) }}"
                                            alt="{{ $library->name }}"
                                            class="h-14 w-14 shrink-0 rounded-xl border border-slate-100 object-cover"
                                        >
                                    @else
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-slate-800">
                                            {{ $library->name }}
                                        </h3>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $library->city ?: 'Kota belum diisi' }}

                                            @if ($library->district)
                                                <span class="mx-1">•</span>
                                                {{ $library->district }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('admin.libraries.show', $library) }}"
                                    class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                >
                                    Lihat Detail
                                </a>

                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>

                        <h3 class="mt-3 text-sm font-semibold text-slate-800">
                            Belum ada data perpustakaan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Tambahkan perpustakaan melalui menu Perpustakaan.
                        </p>

                        <a
                            href="{{ route('admin.libraries.create') }}"
                            class="mt-5 inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Tambah Perpustakaan
                        </a>
                    </div>
                @endif

            </section>

            
            {{-- AKTIVITAS TERBARU --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Aktivitas Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Pantau aktivitas yang dilakukan pengguna dalam sistem.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.activity-logs.index') }}"
                        class="inline-flex items-center text-sm font-semibold text-indigo-600 transition hover:text-indigo-800"
                    >
                        Lihat Semua
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                @if ($recentActivities->count())

                    <div class="divide-y divide-slate-100">

                        @foreach ($recentActivities as $activity)

                            <div class="flex flex-col gap-3 px-6 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex min-w-0 items-start gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-slate-800">
                                            {{ $activity->description ?: $activity->action }}
                                        </h3>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Oleh:
                                            {{ $activity->actor_name ?: 'Pengguna tidak diketahui' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $activity->created_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                </div>

                                <a
                                    href="{{ route('admin.activity-logs.show', $activity) }}"
                                    class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                >
                                    Detail
                                </a>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="px-6 py-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </div>

                        <h3 class="mt-3 text-sm font-semibold text-slate-800">
                            Belum ada aktivitas
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Aktivitas pengguna akan muncul di sini.
                        </p>
                    </div>

                @endif

            </section>


            
            {{-- AKSES CEPAT --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-800">
                        Akses Cepat
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pintasan menuju seluruh pengelolaan utama TemuPendidikan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- KELOLA SEKOLAH --}}
                    <a
                        href="{{ route('admin.schools.index') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-slate-800 group-hover:text-indigo-600">
                                    Kelola Data Sekolah
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pengelolaan informasi sekolah.
                                </p>
                            </div>

                            <span class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-600">→</span>
                        </div>
                    </a>


                    {{-- KELOLA PENGGUNA --}}
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-8a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-slate-800 group-hover:text-blue-600">
                                    Kelola Data Pengguna
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pengelolaan akun dan hak akses pengguna.
                                </p>
                            </div>

                            <span class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-blue-600">→</span>
                        </div>
                    </a>


                    {{-- KELOLA PERPUSTAKAAN --}}
                    <a
                        href="{{ route('admin.libraries.index') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-slate-800 group-hover:text-emerald-600">
                                    Kelola Perpustakaan
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pengelolaan informasi perpustakaan.
                                </p>
                            </div>

                            <span class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-emerald-600">→</span>
                        </div>
                    </a>


                    {{-- RIWAYAT AKTIVITAS --}}
                    <a
                        href="{{ route('admin.activity-logs.index') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-purple-200 hover:shadow-md"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-slate-800 group-hover:text-purple-600">
                                    Riwayat Aktivitas
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pantau aktivitas pengguna dalam sistem.
                                </p>
                            </div>

                            <span class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-purple-600">→</span>
                        </div>
                    </a>

                </div>
            </section>


        </div>
    </div>

</x-admin-layout>
