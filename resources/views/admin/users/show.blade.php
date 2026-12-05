
<x-admin-layout>

    <div class="space-y-7">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <div class="flex items-center gap-2">
                    <span class="h-8 w-1 rounded-full bg-indigo-600"></span>

                    <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                        Detail Pengguna
                    </h2>
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Informasi lengkap akun dan aktivitas favorit pengguna.
                </p>
            </div>

            <div class="flex items-center gap-2">

                <a
                    href="{{ route('admin.users.edit', $user) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 1.687-1.687a2.1 2.1 0 1 1 2.97 2.97l-1.687 1.687M16.862 4.487 7.5 13.85 6 18l4.15-1.5 9.682-9.043M16.862 4.487l3.97 3.97"/>
                    </svg>
                    Edit Pengguna
                </a>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
                    </svg>
                    Kembali
                </a>

            </div>
        </div>


        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif


        {{-- PROFIL PENGGUNA --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="h-2 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-500"></div>

            <div class="p-6 sm:p-8">

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                    {{-- AVATAR --}}
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl
                        {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }}
                        text-3xl font-bold uppercase"
                    >
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>


                    {{-- IDENTITAS --}}
                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl font-bold text-slate-800 sm:text-2xl">
                                {{ $user->name }}
                            </h3>

                            @if ($user->role === 'admin')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                    Administrator
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Pengguna
                                </span>
                            @endif
                        </div>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">

                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H3a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/>
                            </svg>

                            <span class="break-all">{{ $user->email }}</span>
                        </div>

                        @if ($user->id === auth()->id())
                            <span class="mt-3 inline-flex rounded-lg bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                Akun yang sedang digunakan
                            </span>
                        @endif

                    </div>

                </div>


                {{-- RINGKASAN INFORMASI --}}
                <div class="mt-8 grid grid-cols-1 gap-4 border-t border-slate-100 pt-6 sm:grid-cols-2">

                    {{-- TANGGAL BERGABUNG --}}
                    <div class="flex items-center gap-4 rounded-xl bg-slate-50 p-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Tanggal Bergabung
                            </p>

                            <p class="mt-1 text-sm font-bold text-slate-800">
                                {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
                            </p>
                        </div>

                    </div>


                    {{-- JUMLAH FAVORIT --}}
                    <div class="flex items-center gap-4 rounded-xl bg-slate-50 p-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Jumlah Sekolah Favorit
                            </p>

                            <p class="mt-1 text-sm font-bold text-slate-800">
                                {{ $totalFavorites }} Sekolah
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- DAFTAR SEKOLAH FAVORIT --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Sekolah Favorit
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Daftar sekolah yang disimpan oleh pengguna.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center rounded-xl bg-amber-50 px-4 py-2">
                    <span class="text-sm font-semibold text-amber-700">
                        {{ $totalFavorites }} Favorit
                    </span>
                </div>

            </div>


            {{-- TABEL --}}
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100">

                    <thead class="bg-slate-50">
                        <tr>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                No.
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Nama Sekolah
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Jenjang
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Kota
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Tanggal Favorit
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                Aksi
                            </th>

                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100 bg-white">

                        @php
                            $favoriteIndex = 0;
                        @endphp

                        @forelse ($user->favorites as $favorite)

                            @if ($favorite->school)

                                @php
                                    $favoriteIndex++;
                                @endphp

                                <tr class="transition hover:bg-slate-50">

                                    {{-- NOMOR --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        {{ $favoriteIndex }}
                                    </td>


                                    {{-- NAMA SEKOLAH --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                                </svg>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-800">
                                                    {{ $favorite->school->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-400">
                                                    {{ $favorite->school->district?->name ?? 'Kecamatan tidak tersedia' }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>


                                    {{-- JENJANG --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                                            {{ $favorite->school->level ?? '-' }}
                                        </span>
                                    </td>


                                    {{-- KOTA --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $favorite->school->city?->name ?? '-' }}
                                    </td>


                                    {{-- TANGGAL FAVORIT --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $favorite->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>


                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <a
                                            href="{{ route('admin.schools.show', $favorite->school) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                        >
                                            Detail Sekolah
                                        </a>
                                    </td>

                                </tr>

                            @endif

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-bold text-slate-800">
                                        Belum Ada Sekolah Favorit
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Pengguna belum menyimpan sekolah ke daftar favorit.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                        @if ($user->favorites->isNotEmpty() && $favoriteIndex === 0)
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Data sekolah favorit tidak tersedia.
                                </td>
                            </tr>
                        @endif

                    </tbody>

                </table>

            </div>

        </section>


        {{-- TOMBOL KEMBALI --}}
        <div class="flex justify-end">
            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
                </svg>
                Kembali ke Daftar Pengguna
            </a>
        </div>

    </div>

</x-admin-layout>
