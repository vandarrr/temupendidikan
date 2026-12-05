
<x-admin-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Manajemen Data Sekolah
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola seluruh informasi sekolah di TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-7 sm:px-6 lg:px-8">

            {{-- HEADER HALAMAN --}}
            <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-400">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">
                            Dashboard
                        </a>
                        <span>/</span>
                        <span class="text-slate-600">Data Sekolah</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="h-9 w-1 rounded-full bg-indigo-600"></span>
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                                Data Sekolah
                            </h1>
                            <p class="mt-1 text-sm text-slate-500">
                                Kelola, pantau, dan perbarui data sekolah yang terdaftar.
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.schools.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 hover:shadow-md">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Sekolah
                </a>
            </section>


            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m5 13 4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Berhasil</p>
                        <p class="mt-1 text-sm text-emerald-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif


            {{-- NOTIFIKASI ERROR --}}
            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-center gap-2 font-semibold text-red-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Terdapat kesalahan
                    </div>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- RINGKASAN STATISTIK --}}
            <section>
                <div class="mb-4">
                    <h3 class="text-base font-bold text-slate-800">Ringkasan Sekolah</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi jumlah sekolah yang tersimpan dalam sistem.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- TOTAL SEKOLAH --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Sekolah</p>
                                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">Seluruh sekolah terdaftar</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- SEKOLAH NEGERI --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Sekolah Negeri</p>
                                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalPublicSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">Sekolah berstatus negeri</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="m9 12 2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 0 1-8.618 3.04A12.02 12.02 0 0 0 3 12c0 5.591 3.824 10.291 9 11.623C17.176 22.291 21 17.591 21 12c0-1.064-.138-2.096-.382-3.016Z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- SEKOLAH SWASTA --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Sekolah Swasta</p>
                                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ $totalPrivateSchools }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">Sekolah berstatus swasta</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 14 21 9l-9-5-9 5 9 5Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M5 12v5c0 1.105 3.134 2 7 2s7-.895 7-2v-5"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            {{-- PANEL FILTER --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v2a1 1 0 0 1-.293.707L15 12.414V19a1 1 0 0 1-.553.894l-4 2A1 1 0 0 1 9 21v-8.586L3.293 6.707A1 1 0 0 1 3 6V4Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Pencarian dan Filter</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Temukan sekolah berdasarkan nama, alamat, jenjang, status, dan lokasi.
                            </p>
                        </div>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.schools.index') }}" class="p-5 sm:p-6">

                    {{-- PENCARIAN --}}
                    <div class="mb-5">
                        <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cari Sekolah
                        </label>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35"/>
                            </svg>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ request('search') }}"
                                placeholder="Masukkan nama atau alamat sekolah..."
                                class="w-full rounded-xl border border-slate-200 py-3 pl-12 pr-4 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>
                    </div>


                    {{-- FILTER JENJANG DAN STATUS --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label for="level" class="mb-2 block text-sm font-semibold text-slate-700">
                                Jenjang Pendidikan
                            </label>
                            <select name="level" id="level"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                <option value="">Semua Jenjang</option>
                                @foreach(['TK', 'SD', 'SMP', 'SMA', 'SMK', 'UNIVERSITAS'] as $level)
                                    <option value="{{ $level }}" @selected(request('level') == $level)>
                                        {{ $level === 'UNIVERSITAS' ? 'Universitas' : $level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                                Status Sekolah
                            </label>
                            <select name="status" id="status"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                <option value="">Semua Status</option>
                                <option value="NEGERI" @selected(request('status') === 'NEGERI')>Negeri</option>
                                <option value="SWASTA" @selected(request('status') === 'SWASTA')>Swasta</option>
                            </select>
                        </div>

                    </div>


                    {{-- FILTER LOKASI --}}
                    <div class="mt-5">
                        <div class="mb-3">
                            <p class="text-sm font-semibold text-slate-700">Filter Lokasi</p>
                            <p class="mt-1 text-xs text-slate-400">
                                Pilih kota terlebih dahulu untuk memuat kecamatan dan kelurahan.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                            <div>
                                <label for="city_id" class="mb-2 block text-sm font-medium text-slate-600">
                                    Kota / Kabupaten
                                </label>
                                <select name="city_id" id="city_id"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                    <option value="">Semua Kota</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" @selected(request('city_id') == $city->id)>
                                            {{ $city->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="district_id" class="mb-2 block text-sm font-medium text-slate-600">
                                    Kecamatan
                                </label>
                                <select name="district_id" id="district_id"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" @selected(request('district_id') == $district->id)>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="village_id" class="mb-2 block text-sm font-medium text-slate-600">
                                    Kelurahan
                                </label>
                                <select name="village_id" id="village_id"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                    <option value="">Semua Kelurahan</option>
                                    @foreach($villages as $village)
                                        <option value="{{ $village->id }}" @selected(request('village_id') == $village->id)>
                                            {{ $village->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>


                    {{-- TOMBOL FILTER --}}
                    <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35"/>
                            </svg>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.schools.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                            Reset Filter
                        </a>

                    </div>
                </form>
            </section>


            {{-- TABEL SEKOLAH --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Daftar Sekolah</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi sekolah yang telah terdaftar dalam sistem.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700">
                            {{ $schools->total() }} data ditemukan
                        </span>
                    </div>
                </div>


                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    No.
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Informasi Sekolah
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Jenjang
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Status
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Akreditasi
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Lokasi
                                </th>
                                <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @forelse($schools as $index => $school)
                                <tr class="transition hover:bg-slate-50/80">

                                    {{-- NOMOR --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-400">
                                        {{ $schools->firstItem() + $index }}
                                    </td>


                                    {{-- INFORMASI SEKOLAH --}}
                                    <td class="min-w-[270px] px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            @if($school->photo)
                                                <img
                                                    src="{{ asset('storage/' . $school->photo) }}"
                                                    alt="{{ $school->name }}"
                                                    class="h-14 w-14 shrink-0 rounded-xl border border-slate-100 object-cover"
                                                >
                                            @else
                                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-500">
                                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                              d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-8h6v8"/>
                                                    </svg>
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800">
                                                    {{ $school->name }}
                                                </p>

                                                <p class="mt-1 line-clamp-2 max-w-sm text-xs leading-5 text-slate-500">
                                                    {{ $school->address ?: 'Alamat belum tersedia' }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>


                                    {{-- JENJANG --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @php
                                            $levelClasses = [
                                                'TK' => 'bg-pink-50 text-pink-700',
                                                'SD' => 'bg-blue-50 text-blue-700',
                                                'SMP' => 'bg-emerald-50 text-emerald-700',
                                                'SMA' => 'bg-amber-50 text-amber-700',
                                                'SMK' => 'bg-orange-50 text-orange-700',
                                                'UNIVERSITAS' => 'bg-violet-50 text-violet-700',
                                            ];

                                            $levelClass = $levelClasses[$school->level] ?? 'bg-slate-100 text-slate-700';
                                        @endphp

                                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $levelClass }}">
                                            {{ $school->level === 'UNIVERSITAS' ? 'Universitas' : $school->level }}
                                        </span>
                                    </td>


                                    {{-- STATUS --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($school->status === 'NEGERI')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Negeri
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Swasta
                                            </span>
                                        @endif
                                    </td>


                                    {{-- AKREDITASI --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($school->accreditation)
                                            <span class="inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                {{ $school->accreditation }}
                                            </span>
                                        @else
                                            <span class="text-sm text-slate-400">Belum ada</span>
                                        @endif
                                    </td>


                                    {{-- LOKASI --}}
                                    <td class="min-w-[170px] px-5 py-4">
                                        <div class="flex items-start gap-2">
                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                            </svg>

                                            <div>
                                                <p class="text-sm font-medium text-slate-700">
                                                    {{ $school->district?->name ?? '-' }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ $school->village?->name ?? '-' }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-400">
                                                    {{ $school->city?->name ?? '' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>


                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex justify-end gap-2">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('admin.schools.show', $school) }}"
                                               title="Lihat Detail"
                                               aria-label="Lihat detail {{ $school->name }}"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-blue-600 transition hover:bg-blue-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                                </svg>
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.schools.edit', $school) }}"
                                               title="Edit Sekolah"
                                               aria-label="Edit {{ $school->name }}"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-amber-100 bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="m16.862 4.487 1.687-1.687a2.121 2.121 0 0 1 3 3l-9.193 9.193-4 1 1-4 7.506-7.506Z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/>
                                                </svg>
                                            </a>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('admin.schools.destroy', $school) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data sekolah {{ addslashes($school->name) }}? Data yang dihapus tidak dapat dikembalikan.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        title="Hapus Sekolah"
                                                        aria-label="Hapus {{ $school->name }}"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 bg-red-50 text-red-600 transition hover:bg-red-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 7 18.133 19.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3m-4 0h14"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex max-w-md flex-col items-center">

                                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                          d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-8h6v8"/>
                                                </svg>
                                            </div>

                                            <h4 class="mt-4 font-bold text-slate-700">
                                                Tidak Ada Data Sekolah
                                            </h4>

                                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                                Tidak ditemukan sekolah yang sesuai dengan pencarian atau filter yang dipilih.
                                            </p>

                                            @if(request()->hasAny(['search', 'level', 'status', 'city_id', 'district_id', 'village_id']))
                                                <a href="{{ route('admin.schools.index') }}"
                                                   class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                                                    Reset semua filter
                                                </a>
                                            @else
                                                <a href="{{ route('admin.schools.create') }}"
                                                   class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                                                    + Tambahkan sekolah pertama
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>


                {{-- PAGINATION --}}
                @if($schools->hasPages())
                    <div class="flex flex-col justify-between gap-4 border-t border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                        <p class="text-sm text-slate-500">
                            Menampilkan
                            <span class="font-semibold text-slate-700">{{ $schools->firstItem() }}</span>
                            sampai
                            <span class="font-semibold text-slate-700">{{ $schools->lastItem() }}</span>
                            dari
                            <span class="font-semibold text-slate-700">{{ $schools->total() }}</span>
                            sekolah
                        </p>

                        <div>
                            {{ $schools->links() }}
                        </div>

                    </div>
                @endif

            </section>

        </div>
    </div>


    {{-- JAVASCRIPT FILTER LOKASI --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const citySelect = document.getElementById('city_id');
            const districtSelect = document.getElementById('district_id');
            const villageSelect = document.getElementById('village_id');

            if (!citySelect || !districtSelect || !villageSelect) {
                return;
            }

            function setPlaceholder(select, text) {
                select.innerHTML = '';

                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;

                select.appendChild(option);
            }

            function appendOptions(select, items, placeholder) {
                setPlaceholder(select, placeholder);

                items.forEach(function (item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    select.appendChild(option);
                });
            }

            // KOTA -> KECAMATAN
            citySelect.addEventListener('change', function () {

                const cityId = this.value;

                setPlaceholder(districtSelect, cityId ? 'Memuat kecamatan...' : 'Semua Kecamatan');
                setPlaceholder(villageSelect, 'Semua Kelurahan');

                districtSelect.disabled = true;
                villageSelect.disabled = true;

                if (!cityId) {
                    districtSelect.disabled = false;
                    villageSelect.disabled = false;
                    return;
                }

                fetch(`/locations/cities/${encodeURIComponent(cityId)}/districts`)
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal mengambil data kecamatan.');
                        }

                        return response.json();
                    })
                    .then(function (data) {
                        appendOptions(districtSelect, data, 'Semua Kecamatan');
                        districtSelect.disabled = false;
                    })
                    .catch(function (error) {
                        console.error(error);
                        setPlaceholder(districtSelect, 'Gagal memuat kecamatan');
                        districtSelect.disabled = false;
                    });
            });


            // KECAMATAN -> KELURAHAN
            districtSelect.addEventListener('change', function () {

                const districtId = this.value;

                setPlaceholder(villageSelect, districtId ? 'Memuat kelurahan...' : 'Semua Kelurahan');
                villageSelect.disabled = true;

                if (!districtId) {
                    villageSelect.disabled = false;
                    return;
                }

                fetch(`/locations/districts/${encodeURIComponent(districtId)}/villages`)
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal mengambil data kelurahan.');
                        }

                        return response.json();
                    })
                    .then(function (data) {
                        appendOptions(villageSelect, data, 'Semua Kelurahan');
                        villageSelect.disabled = false;
                    })
                    .catch(function (error) {
                        console.error(error);
                        setPlaceholder(villageSelect, 'Gagal memuat kelurahan');
                        villageSelect.disabled = false;
                    });
            });

        });
    </script>

</x-admin-layout>
