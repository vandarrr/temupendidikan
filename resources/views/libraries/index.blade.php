
<x-app-layout>
    <div class="min-h-screen bg-slate-50">

        {{-- HERO HEADER --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-indigo-950 via-indigo-800 to-violet-800">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-violet-400/10"></div>

            <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold tracking-wide text-indigo-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.5v11m-7-8h14M5 19h14M7 4h10a2 2 0 012 2v13H5V6a2 2 0 012-2z"/>
                        </svg>
                        DIREKTORI PERPUSTAKAAN
                    </span>

                    <h1 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Temukan Perpustakaan
                        <span class="text-indigo-200">Pilihan Anda</span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-sm leading-7 text-indigo-100 sm:text-base">
                        Jelajahi informasi perpustakaan, lokasi, fasilitas, dan jam operasional untuk menemukan tempat membaca dan belajar yang sesuai dengan kebutuhan Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <div class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm text-white backdrop-blur">
                            <svg class="h-5 w-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                            </svg>
                            Informasi lokasi
                        </div>

                        <div class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm text-white backdrop-blur">
                            <svg class="h-5 w-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Jam operasional
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            {{-- FILTER --}}
            <div class="-mt-16 relative z-10 mb-10 rounded-2xl border border-slate-200 bg-white p-5 shadow-xl sm:p-7">

                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Cari Perpustakaan
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Gunakan pencarian dan filter lokasi untuk menemukan perpustakaan.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">
                        Filter Lokasi
                    </span>
                </div>

                <form id="libraryFilterForm" action="{{ route('libraries.index') }}" method="GET">

                    {{-- KOORDINAT GPS PENGGUNA --}}
                    <input type="hidden" name="user_latitude" id="user_latitude"
                           value="{{ request('user_latitude') }}">

                    <input type="hidden" name="user_longitude" id="user_longitude"
                           value="{{ request('user_longitude') }}">

                    {{-- SEMUA FILTER --}}
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">

                        {{-- PENCARIAN --}}
                        <div class="min-w-0 lg:col-span-4">
                            <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                                Nama atau Alamat
                            </label>

                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                        <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                                    </svg>
                                </div>

                                <input
                                    type="text"
                                    id="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari nama atau alamat perpustakaan..."
                                    class="w-full rounded-xl border-slate-200 py-3 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>
                        </div>

                        {{-- KOTA/KABUPATEN --}}
                        <div class="min-w-0 lg:col-span-2">
                            <label for="city" class="mb-2 block text-sm font-medium text-slate-700">
                                Kota/Kabupaten
                            </label>

                            <select name="city" id="city"
                                class="w-full rounded-xl border-slate-200 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Kota/Kabupaten</option>

                                @foreach($cities as $city)
                                    <option value="{{ $city }}"
                                        {{ request('city') == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- KECAMATAN --}}
                        <div class="min-w-0 lg:col-span-2">
                            <label for="district" class="mb-2 block text-sm font-medium text-slate-700">
                                Kecamatan
                            </label>

                            <select name="district" id="district"
                                class="w-full rounded-xl border-slate-200 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">Pilih Kota/Kabupaten dahulu</option>
                            </select>
                        </div>

                        {{-- KELURAHAN/DESA --}}
                        <div class="min-w-0 lg:col-span-2">
                            <label for="village" class="mb-2 block text-sm font-medium text-slate-700">
                                Kelurahan/Desa
                            </label>

                            <select name="village" id="village"
                                class="w-full rounded-xl border-slate-200 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">Pilih Kecamatan dahulu</option>
                            </select>
                        </div>

                        {{-- PENGURUTAN --}}
                        <div class="min-w-0 lg:col-span-2">
                            <label for="sort" class="mb-2 block text-sm font-medium text-slate-700">
                                Urutkan
                            </label>

                            <select name="sort" id="sort"
                                class="w-full rounded-xl border-slate-200 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>
                                    Terbaru
                                </option>

                                <option value="nearest" {{ $sort === 'nearest' ? 'selected' : '' }}>
                                    Terdekat
                                </option>
                            </select>
                        </div>

                    </div>

                    {{-- TOMBOL FILTER --}}
                    <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">

                        <button
                            type="submit"
                            id="filterSubmitButton"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                            </svg>
                            Cari Perpustakaan
                        </button>

                        @if(
                            request()->filled('search') ||
                            request()->filled('city') ||
                            request()->filled('district') ||
                            request()->filled('village') ||
                            request()->filled('sort') ||
                            request()->filled('user_latitude') ||
                            request()->filled('user_longitude')
                        )
                            <a href="{{ route('libraries.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                                Reset Filter
                            </a>
                        @endif

                    </div>

                    {{-- INFORMASI LOKASI --}}
                    @if($locationMissing)
                        <div class="mt-4 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                            <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.3 3.8 2.7 17a2 2 0 001.7 3h15.2a2 2 0 001.7-3L13.7 3.8a2 2 0 00-3.4 0z"/>
                            </svg>

                            <div>
                                <strong>Lokasi GPS belum tersedia.</strong>
                                Izinkan akses lokasi pada browser untuk mencari perpustakaan terdekat.
                            </div>
                        </div>
                    @elseif($sort === 'nearest' && $hasUserLocation)
                        <div class="mt-4 flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">
                            <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                            </svg>

                            <div>
                                <strong>Lokasi berhasil ditemukan.</strong>
                                Perpustakaan diurutkan berdasarkan jarak dari posisi Anda.
                            </div>
                        </div>
                    @endif

                </form>
            </div>

            {{-- HASIL PENCARIAN --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 sm:text-2xl">
                        Daftar Perpustakaan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        @if($sort === 'nearest' && $hasUserLocation)
                            Perpustakaan diurutkan dari lokasi terdekat.
                        @else
                            Temukan perpustakaan yang tersedia dalam direktori.
                        @endif
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <span class="text-sm text-slate-600">
                        <strong class="text-slate-800">{{ $libraries->total() }}</strong>
                        perpustakaan ditemukan
                    </span>
                </div>
            </div>

            {{-- DAFTAR PERPUSTAKAAN --}}
            @if($libraries->count())

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($libraries as $library)

                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- FOTO --}}
                            <div class="relative h-52 overflow-hidden bg-slate-100">
                                @if($library->photo)
                                    <img
                                        src="{{ asset('storage/' . $library->photo) }}"
                                        alt="{{ $library->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full flex-col items-center justify-center gap-2 text-slate-400">
                                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5h16v14H4z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 15 5-5 4 4 3-3 4 4M9 9h.01"/>
                                        </svg>
                                        <span class="text-sm">Foto belum tersedia</span>
                                    </div>
                                @endif

                                <div class="absolute left-4 top-4">
                                    <span class="rounded-lg bg-white/95 px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-sm backdrop-blur">
                                        Perpustakaan
                                    </span>
                                </div>
                            </div>

                            {{-- INFORMASI --}}
                            <div class="flex flex-1 flex-col p-5">

                                <h3 class="text-lg font-bold leading-snug text-slate-800 transition group-hover:text-indigo-700">
                                    {{ $library->name }}
                                </h3>

                                {{-- ALAMAT --}}
                                <div class="mt-3 flex items-start gap-2 text-sm leading-6 text-slate-500">
                                    <svg class="mt-1 h-4 w-4 flex-shrink-0 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                        <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                                    </svg>

                                    <p class="line-clamp-2">
                                        {{ $library->address }}
                                    </p>
                                </div>

                                {{-- JARAK DARI LOKASI PENGGUNA --}}
                                @if($sort === 'nearest' && $hasUserLocation && isset($library->distance_km))
                                    <div class="mt-3">
                                        <span class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                                <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                                            </svg>

                                            @if($library->distance_km < 1)
                                                {{ number_format($library->distance_km * 1000, 0, ',', '.') }} meter dari Anda
                                            @else
                                                {{ number_format($library->distance_km, 2, ',', '.') }} km dari Anda
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                {{-- LOKASI --}}
                                @if($library->city || $library->district || $library->village)
                                    <div class="mt-4 flex flex-wrap gap-2">

                                        @if($library->city)
                                            <span class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                                                {{ $library->city }}
                                            </span>
                                        @endif

                                        @if($library->district)
                                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                                {{ $library->district }}
                                            </span>
                                        @endif

                                        @if($library->village)
                                            <span class="rounded-lg bg-violet-50 px-3 py-1.5 text-xs font-medium text-violet-700">
                                                {{ $library->village }}
                                            </span>
                                        @endif

                                    </div>
                                @endif

                                {{-- JAM OPERASIONAL --}}
                                <div class="mt-4 border-t border-slate-100 pt-4">
                                    @if($library->opening_hours)
                                        <div class="flex items-start gap-2 text-sm text-slate-600">
                                            <svg class="mt-0.5 h-4 w-4 flex-shrink-0 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="9" stroke-width="2"/>
                                                <path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2"/>
                                            </svg>

                                            <div>
                                                <p class="text-xs font-semibold text-slate-400">
                                                    JAM OPERASIONAL
                                                </p>
                                                <p class="mt-1 font-medium">
                                                    {{ $library->opening_hours }}
                                                </p>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-sm text-slate-400">
                                            Informasi jam operasional belum tersedia.
                                        </p>
                                    @endif
                                </div>

                                {{-- DETAIL --}}
                                <div class="mt-auto pt-5">
                                    <a
                                        href="{{ route('libraries.show', $library) }}"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                    >
                                        Lihat Detail

                                        <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                </div>

                            </div>
                        </article>

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                @if($libraries->hasPages())
                    <div class="mt-10 rounded-2xl border border-slate-200 bg-white px-4 py-5 shadow-sm sm:px-6">

                        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm text-slate-500">
                                Menampilkan
                                <strong class="font-semibold text-slate-800">
                                    {{ $libraries->firstItem() }}–{{ $libraries->lastItem() }}
                                </strong>
                                dari
                                <strong class="font-semibold text-slate-800">
                                    {{ $libraries->total() }}
                                </strong>
                                perpustakaan
                            </p>

                            <p class="text-sm text-slate-500">
                                Halaman
                                <strong class="font-semibold text-slate-800">
                                    {{ $libraries->currentPage() }}
                                </strong>
                                dari
                                <strong class="font-semibold text-slate-800">
                                    {{ $libraries->lastPage() }}
                                </strong>
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            {{ $libraries->onEachSide(1)->links() }}
                        </div>

                    </div>
                @endif

            @else

                {{-- DATA KOSONG --}}
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-50">
                        <svg class="h-10 w-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5h16v14H4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 9h8M8 13h8M8 17h5"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-xl font-bold text-slate-800">
                        Perpustakaan Tidak Ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        @if(
                            request()->filled('search') ||
                            request()->filled('city') ||
                            request()->filled('district') ||
                            request()->filled('village') ||
                            $sort === 'nearest'
                        )
                            Tidak ditemukan perpustakaan yang sesuai dengan kata kunci, filter lokasi, atau koordinat yang tersedia.
                        @else
                            Belum ada data perpustakaan yang ditambahkan oleh administrator.
                        @endif
                    </p>

                    @if(
                        request()->filled('search') ||
                        request()->filled('city') ||
                        request()->filled('district') ||
                        request()->filled('village') ||
                        request()->filled('sort') ||
                        request()->filled('user_latitude') ||
                        request()->filled('user_longitude')
                    )
                        <a
                            href="{{ route('libraries.index') }}"
                            class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Reset Filter
                        </a>
                    @endif

                </div>

            @endif

        </div>
    </div>

    {{-- FILTER LOKASI BERTINGKAT DAN GPS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ==========================================
            // FILTER LOKASI BERTINGKAT
            // ==========================================

            const locations = @json($locations);

            const citySelect = document.getElementById('city');
            const districtSelect = document.getElementById('district');
            const villageSelect = document.getElementById('village');

            const selectedCity = @json(request('city'));
            const selectedDistrict = @json(request('district'));
            const selectedVillage = @json(request('village'));

            function uniqueSorted(values) {
                return [...new Set(
                    values.filter(value =>
                        typeof value === 'string' && value.trim() !== ''
                    )
                )].sort((a, b) => a.localeCompare(b, 'id'));
            }

            function setOptions(select, values, placeholder, selectedValue = '') {
                select.innerHTML = '';

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = placeholder;
                select.appendChild(defaultOption);

                uniqueSorted(values).forEach(value => {
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = value;

                    if (value === selectedValue) {
                        option.selected = true;
                    }

                    select.appendChild(option);
                });
            }

            function updateVillages(city, district, villageToSelect = '') {
                const filtered = locations.filter(item => {
                    return item.city === city && item.district === district;
                });

                const villages = filtered.map(item => item.village);

                setOptions(
                    villageSelect,
                    villages,
                    district ? 'Semua Kelurahan/Desa' : 'Pilih Kecamatan dahulu',
                    villageToSelect
                );

                villageSelect.disabled = !city || !district;
            }

            function updateDistricts(city, districtToSelect = '') {
                const filtered = locations.filter(item => item.city === city);
                const districts = filtered.map(item => item.district);

                setOptions(
                    districtSelect,
                    districts,
                    city ? 'Semua Kecamatan' : 'Pilih Kota/Kabupaten dahulu',
                    districtToSelect
                );

                updateVillages(
                    city,
                    districtToSelect,
                    districtToSelect ? selectedVillage : ''
                );

                districtSelect.disabled = !city;
                villageSelect.disabled = !city || !districtToSelect;
            }

            // Inisialisasi saat halaman dibuka.
            if (selectedCity) {
                updateDistricts(selectedCity, selectedDistrict);
            } else {
                setOptions(
                    districtSelect,
                    [],
                    'Pilih Kota/Kabupaten dahulu'
                );

                setOptions(
                    villageSelect,
                    [],
                    'Pilih Kecamatan dahulu'
                );

                districtSelect.disabled = true;
                villageSelect.disabled = true;
            }

            // Ketika kota/kabupaten berubah.
            citySelect.addEventListener('change', function () {
                updateDistricts(this.value);
            });

            // Ketika kecamatan berubah.
            districtSelect.addEventListener('change', function () {
                updateVillages(citySelect.value, this.value);
            });

            // ==========================================
            // PENCARIAN PERPUSTAKAAN TERDEKAT (GPS)
            // ==========================================

            const filterForm = document.getElementById('libraryFilterForm');
            const sortSelect = document.getElementById('sort');

            const latitudeInput = document.getElementById('user_latitude');
            const longitudeInput = document.getElementById('user_longitude');

            const submitButton = document.getElementById('filterSubmitButton');

            let locationRequestInProgress = false;

            filterForm.addEventListener('submit', function (event) {

                // Jika memilih Terbaru, langsung kirim form.
                if (sortSelect.value !== 'nearest') {
                    return;
                }

                // Jika koordinat GPS sudah tersedia, langsung kirim.
                if (
                    latitudeInput.value.trim() !== '' &&
                    longitudeInput.value.trim() !== ''
                ) {
                    return;
                }

                // Cegah form dikirim sebelum GPS didapatkan.
                event.preventDefault();

                if (locationRequestInProgress) {
                    return;
                }

                if (!navigator.geolocation) {
                    alert('Browser Anda tidak mendukung fitur GPS.');
                    sortSelect.value = 'latest';
                    return;
                }

                locationRequestInProgress = true;

                const originalButtonText = submitButton.innerHTML;

                submitButton.disabled = true;
                submitButton.innerHTML = `
                    <svg class="h-5 w-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
                        <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    Mengambil Lokasi...
                `;

                navigator.geolocation.getCurrentPosition(

                    // GPS BERHASIL
                    function (position) {

                        latitudeInput.value = position.coords.latitude;
                        longitudeInput.value = position.coords.longitude;

                        // Kirim form menggunakan koordinat GPS.
                        filterForm.submit();
                    },

                    // GPS GAGAL
                    function (error) {

                        let message = 'Gagal mendapatkan lokasi Anda.';

                        if (error.code === error.PERMISSION_DENIED) {
                            message = 'Izin lokasi ditolak. Silakan izinkan akses lokasi melalui pengaturan browser.';
                        } else if (error.code === error.POSITION_UNAVAILABLE) {
                            message = 'Informasi lokasi tidak tersedia. Periksa GPS atau koneksi perangkat Anda.';
                        } else if (error.code === error.TIMEOUT) {
                            message = 'Waktu permintaan lokasi habis. Silakan coba kembali.';
                        }

                        alert(message);

                        sortSelect.value = 'latest';

                        submitButton.disabled = false;
                        submitButton.innerHTML = originalButtonText;

                        locationRequestInProgress = false;
                    },

                    {
                        enableHighAccuracy: true,
                        timeout: 15000,
                        maximumAge: 0
                    }
                );
            });

        });
    </script>
</x-app-layout>
