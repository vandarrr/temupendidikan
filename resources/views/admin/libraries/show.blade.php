
<x-admin-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Detail Perpustakaan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap perpustakaan.
                </p>
            </div>

            <a
                href="{{ route('admin.libraries.edit', $library) }}"
                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Edit Perpustakaan
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- FOTO DAN NAMA --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            @if($library->photo)
                <img
                    src="{{ asset('storage/' . $library->photo) }}"
                    alt="{{ $library->name }}"
                    class="h-72 w-full object-cover"
                >
            @else
                <div class="flex h-56 items-center justify-center bg-indigo-50 text-7xl">
                    📚
                </div>
            @endif

            <div class="p-6">
                <h3 class="text-2xl font-bold text-slate-800">
                    {{ $library->name }}
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $library->address }}
                </p>

                <div class="mt-3 flex flex-wrap gap-2">
                    @if($library->city)
                        <span class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700">
                            Kota/Kabupaten: {{ $library->city }}
                        </span>
                    @endif

                    @if($library->district)
                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700">
                            Kecamatan: {{ $library->district }}
                        </span>
                    @endif
                </div>
            </div>

        </div>

        {{-- INFORMASI --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            {{-- INFORMASI KONTAK --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-5 font-bold text-slate-800">
                    Informasi Kontak
                </h3>

                <div class="space-y-4">

                    <div>
                        <p class="text-xs text-slate-400">Nomor Telepon</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $library->phone ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Website</p>

                        @if($library->website)
                            <a
                                href="{{ $library->website }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-1 block text-sm text-indigo-600 hover:underline"
                            >
                                {{ $library->website }}
                            </a>
                        @else
                            <p class="mt-1 text-sm text-slate-700">-</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Jam Operasional</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $library->opening_hours ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- INFORMASI LOKASI --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-5 font-bold text-slate-800">
                    Informasi Lokasi
                </h3>

                <div class="space-y-4">

                    <div>
                        <p class="text-xs text-slate-400">Kota/Kabupaten</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $library->city ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Kecamatan</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $library->district ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Latitude</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $library->latitude ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Longitude</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $library->longitude ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Google Maps</p>

                        @if($library->google_maps_url)
                            <a
                                href="{{ $library->google_maps_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-1 inline-block text-sm text-indigo-600 hover:underline"
                            >
                                Lihat Lokasi
                            </a>
                        @else
                            <p class="mt-1 text-sm text-slate-700">-</p>
                        @endif
                    </div>

                </div>
            </div>

        </div>

        {{-- DESKRIPSI --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 font-bold text-slate-800">
                Deskripsi Perpustakaan
            </h3>

            <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
                {{ $library->description ?: 'Belum ada deskripsi perpustakaan.' }}
            </p>
        </div>

        {{-- TOMBOL --}}
        <div class="flex justify-end">
            <a
                href="{{ route('admin.libraries.index') }}"
                class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
                Kembali ke Daftar
            </a>
        </div>

    </div>

</x-admin-layout>
