
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('libraries.index') }}"
                class="mb-6 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800"
            >
                &larr; Kembali ke daftar perpustakaan
            </a>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- FOTO PERPUSTAKAAN --}}
                @if($library->photo)
                    <img
                        src="{{ asset('storage/' . $library->photo) }}"
                        alt="{{ $library->name }}"
                        class="h-72 w-full object-cover"
                    >
                @else
                    <div class="flex h-72 items-center justify-center bg-slate-100 text-slate-400">
                        Tidak ada foto perpustakaan
                    </div>
                @endif

                <div class="p-6 sm:p-8">

                    {{-- NAMA PERPUSTAKAAN --}}
                    <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                        {{ $library->name }}
                    </h1>

                    {{-- NOTIFIKASI --}}
                    @if(session('success'))
                        <div class="mt-5 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- TOMBOL FAVORIT --}}
                    <div class="mt-5">

                        @if($isFavorite)

                            <form
                                action="{{ route('libraries.favorite.destroy', $library) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Hapus perpustakaan ini dari favorit?')"
                                    class="rounded-xl border border-red-300 bg-white px-6 py-3 font-semibold text-red-600 transition hover:bg-red-50"
                                >
                                    ♥ Hapus dari Favorit
                                </button>
                            </form>

                        @else

                            <form
                                action="{{ route('libraries.favorite.store', $library) }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    ♡ Tambah ke Favorit
                                </button>
                            </form>

                        @endif

                    </div>

                    <div class="mt-7 space-y-6">

                        {{-- INFORMASI ALAMAT --}}
                        <div>
                            <h2 class="text-sm font-semibold text-slate-500">
                                Alamat Lengkap
                            </h2>

                            <p class="mt-1 leading-relaxed text-slate-700">
                                {{ $library->address }}
                            </p>
                        </div>

                        {{-- KOTA DAN KECAMATAN --}}
                        @if($library->city || $library->district)

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                @if($library->city)
                                    <div>
                                        <h2 class="text-sm font-semibold text-slate-500">
                                            Kota/Kabupaten
                                        </h2>

                                        <p class="mt-1 font-medium text-slate-700">
                                            {{ $library->city }}
                                        </p>
                                    </div>
                                @endif

                                @if($library->district)
                                    <div>
                                        <h2 class="text-sm font-semibold text-slate-500">
                                            Kecamatan
                                        </h2>

                                        <p class="mt-1 font-medium text-slate-700">
                                            {{ $library->district }}
                                        </p>
                                    </div>
                                @endif

                            </div>

                        @endif

                        {{-- LOKASI GOOGLE MAPS --}}
                        <div>
                            <h2 class="text-sm font-semibold text-slate-500">
                                Lokasi Perpustakaan
                            </h2>

                            @if($library->latitude !== null && $library->longitude !== null)

                                {{-- PETA INTERAKTIF --}}
                                <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                                    <iframe
                                        src="https://www.google.com/maps?q={{ $library->latitude }},{{ $library->longitude }}&output=embed"
                                        width="100%"
                                        height="350"
                                        style="border:0;"
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        allowfullscreen
                                    ></iframe>
                                </div>

                                {{-- PETUNJUK ARAH --}}
                                <a
                                    href="https://www.google.com/maps/dir/?api=1&destination={{ $library->latitude }},{{ $library->longitude }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-3 inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    Petunjuk Arah ke Lokasi
                                </a>

                            @elseif($library->google_maps_url)

                                <p class="mt-2 text-sm text-amber-600">
                                    Koordinat lokasi belum tersedia.
                                </p>

                                <a
                                    href="{{ $library->google_maps_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-3 inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    Buka Lokasi di Google Maps
                                </a>

                            @else

                                <p class="mt-2 text-sm text-slate-500">
                                    Lokasi perpustakaan belum tersedia.
                                </p>

                            @endif
                        </div>

                        {{-- JAM OPERASIONAL --}}
                        @if($library->opening_hours)
                            <div>
                                <h2 class="text-sm font-semibold text-slate-500">
                                    Jam Operasional
                                </h2>

                                <p class="mt-1 text-slate-700">
                                    {{ $library->opening_hours }}
                                </p>
                            </div>
                        @endif

                        {{-- NOMOR TELEPON --}}
                        @if($library->phone)
                            <div>
                                <h2 class="text-sm font-semibold text-slate-500">
                                    Nomor Telepon
                                </h2>

                                <p class="mt-1 text-slate-700">
                                    {{ $library->phone }}
                                </p>
                            </div>
                        @endif

                        {{-- WEBSITE --}}
                        @if($library->website)
                            <div>
                                <h2 class="text-sm font-semibold text-slate-500">
                                    Website
                                </h2>

                                <a
                                    href="{{ $library->website }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-1 inline-block break-all text-indigo-600 hover:underline"
                                >
                                    {{ $library->website }}
                                </a>
                            </div>
                        @endif

                        {{-- DESKRIPSI --}}
                        @if($library->description)
                            <div>
                                <h2 class="text-sm font-semibold text-slate-500">
                                    Deskripsi
                                </h2>

                                <p class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $library->description }}</p>
                            </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>

</x-app-layout>
