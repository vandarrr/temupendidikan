
<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-slate-800">
                Detail Sekolah
            </h2>
            <p class="text-sm text-slate-500">
                Informasi lengkap dan profil sekolah yang terdaftar.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- HEADER HALAMAN --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs text-slate-400">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">
                        Dashboard
                    </a>
                    <span>/</span>
                    <a href="{{ route('admin.schools.index') }}" class="hover:text-indigo-600">
                        Data Sekolah
                    </a>
                    <span>/</span>
                    <span class="text-slate-600">Detail</span>
                </div>

                <h1 class="border-l-4 border-indigo-600 pl-3 text-2xl font-bold text-slate-800">
                    Detail Sekolah
                </h1>
                <p class="mt-2 pl-4 text-sm text-slate-500">
                    Informasi lengkap mengenai identitas, lokasi, dan profil sekolah.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.schools.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>

                <a href="{{ route('admin.schools.edit', $school) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Sekolah
                </a>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- PROFIL SEKOLAH --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="h-2 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-500"></div>

            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center">
                <div class="h-28 w-28 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    @if($school->photo)
                        <img
                            src="{{ asset('storage/' . $school->photo) }}"
                            alt="{{ $school->name }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center">
                            <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-8h6v8"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        Profil Sekolah
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $school->name }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $school->village?->name ?? '-' }},
                        {{ $school->district?->name ?? '-' }},
                        {{ $school->city?->name ?? '-' }}
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                            {{ $school->level }}
                        </span>

                        @if($school->status === 'NEGERI')
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                Sekolah Negeri
                            </span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                Sekolah Swasta
                            </span>
                        @endif

                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                            Akreditasi {{ $school->accreditation ?: '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN INFORMASI --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M2 21h20M9 7h2m-2 4h2m-2 4h2m4-8h2m-2 4h2m-2 4h2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Jenjang Pendidikan</p>
                        <p class="mt-1 font-bold text-slate-800">{{ $school->level }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Status Sekolah</p>
                        <p class="mt-1 font-bold text-slate-800">{{ ucfirst(strtolower($school->status)) }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.164c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.96c.3.922-.755 1.688-1.539 1.118l-3.368-2.448a1 1 0 00-1.176 0l-3.368 2.448c-.784.57-1.838-.196-1.539-1.118l1.287-3.96a1 1 0 00-.364-1.118L4.04 9.387c-.783-.57-.38-1.81.588-1.81h4.164a1 1 0 00.951-.69l1.306-3.96z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Akreditasi</p>
                        <p class="mt-1 font-bold text-slate-800">{{ $school->accreditation ?: 'Belum tersedia' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- INFORMASI IDENTITAS --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="font-bold text-slate-800">Informasi Identitas Sekolah</h3>
                <p class="mt-1 text-sm text-slate-500">Data dasar sekolah yang tersimpan dalam sistem.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama Sekolah</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenjang Pendidikan</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->level }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Status Sekolah</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->status }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Akreditasi</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->accreditation ?: '-' }}</p>
                </div>
            </div>
        </div>

        {{-- INFORMASI LOKASI --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="font-bold text-slate-800">Informasi Lokasi</h3>
                <p class="mt-1 text-sm text-slate-500">Alamat administratif dan lokasi sekolah.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Kota / Kabupaten</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->city?->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Kecamatan</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->district?->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Kelurahan</p>
                    <p class="mt-2 font-semibold text-slate-800">{{ $school->village?->name ?? '-' }}</p>
                </div>

                <div class="sm:col-span-3">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Alamat Lengkap</p>
                    <p class="mt-2 whitespace-pre-line leading-relaxed text-slate-700">
                        {{ $school->address ?: 'Alamat belum tersedia.' }}
                    </p>
                </div>
            </div>

            @if($school->google_maps)
                <div class="border-t border-slate-100 px-6 py-4">
                    <a href="{{ $school->google_maps }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 21s8-4.5 8-10a8 8 0 10-16 0c0 5.5 8 10 8 10z"/>
                            <circle cx="12" cy="11" r="2.5"/>
                        </svg>
                        Buka Lokasi di Google Maps
                    </a>
                </div>
            @endif
        </div>

        {{-- PETA LOKASI --}}
        @if($school->latitude !== null && $school->longitude !== null)
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="font-bold text-slate-800">Peta Lokasi Sekolah</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Posisi sekolah berdasarkan koordinat yang tersimpan.
                    </p>
                </div>

                <div class="p-4">
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <iframe
                            title="Peta lokasi {{ $school->name }}"
                            src="https://maps.google.com/maps?q={{ $school->latitude }},{{ $school->longitude }}&z=15&output=embed"
                            width="100%"
                            height="360"
                            style="border:0;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <div class="mt-4 flex flex-col gap-2 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-slate-500">
                            Latitude: <span class="font-medium text-slate-700">{{ $school->latitude }}</span>
                            <span class="mx-1">|</span>
                            Longitude: <span class="font-medium text-slate-700">{{ $school->longitude }}</span>
                        </p>

                        <a
                            href="https://www.google.com/maps?q={{ $school->latitude }},{{ $school->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                            Buka peta lebih besar
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- INFORMASI TAMBAHAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="font-bold text-slate-800">Informasi Tambahan</h3>
                <p class="mt-1 text-sm text-slate-500">Informasi online dan deskripsi sekolah.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Website Sekolah</p>

                    @if($school->website)
                        <a href="{{ $school->website }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2 block break-all font-medium text-indigo-600 hover:underline">
                            {{ $school->website }}
                        </a>
                    @else
                        <p class="mt-2 text-sm text-slate-500">Belum tersedia</p>
                    @endif
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Koordinat</p>
                    @if($school->latitude !== null && $school->longitude !== null)
                        <p class="mt-2 font-medium text-slate-700">
                            {{ $school->latitude }}, {{ $school->longitude }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-slate-500">Belum tersedia</p>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Deskripsi Sekolah</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-700">
                        {{ $school->description ?: 'Belum ada deskripsi sekolah.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI SISTEM --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="font-bold text-slate-800">Informasi Sistem</h3>
                <p class="mt-1 text-sm text-slate-500">Riwayat pencatatan data sekolah.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Tanggal Dibuat</p>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ $school->created_at?->format('d F Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Terakhir Diperbarui</p>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ $school->updated_at?->format('d F Y, H:i') ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- TOMBOL BAWAH --}}
        <div class="flex justify-end gap-3 pb-2">
            <a href="{{ route('admin.schools.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                Kembali ke Daftar
            </a>

            <a href="{{ route('admin.schools.edit', $school) }}"
               class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Edit Sekolah
            </a>
        </div>

    </div>
</x-admin-layout>
