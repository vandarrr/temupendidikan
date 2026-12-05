
<x-admin-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Edit Data Sekolah
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi sekolah yang terdaftar di TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 text-xs text-slate-400">
                    Dashboard / Data Sekolah / Edit Sekolah
                </div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Edit Data Sekolah
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi sekolah secara lengkap.
                </p>
            </div>

            <a href="{{ route('admin.schools.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        {{-- IDENTITAS SEKOLAH --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="h-1.5 bg-gradient-to-r from-indigo-600 to-purple-500"></div>

            <div class="flex flex-wrap items-center gap-4 p-5">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-indigo-50 text-3xl">
                    @if($school->photo)
                        <img src="{{ asset('storage/'.$school->photo) }}"
                             alt="{{ $school->name }}"
                             class="h-full w-full object-cover">
                    @else
                        📚
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold text-slate-800">
                        {{ $school->name }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $school->city?->name ?? 'Kota belum tersedia' }}
                        ·
                        {{ $school->district?->name ?? 'Kecamatan belum tersedia' }}
                    </p>

                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                            {{ $school->level }}
                        </span>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $school->status === 'NEGERI' ? 'Negeri' : 'Swasta' }}
                        </span>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-xs text-slate-400">Terdaftar sejak</p>
                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        {{ $school->created_at?->format('d M Y') ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>

                    <div>
                        <p class="font-semibold text-red-700">
                            Terdapat kesalahan pada formulir.
                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- FORM --}}
        <form id="schoolForm"
              action="{{ route('admin.schools.update', $school) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf
            @method('PUT')

            {{-- INFORMASI DASAR --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Dasar
                        </h3>
                        <p class="text-xs text-slate-400">
                            Informasi utama mengenai identitas sekolah.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    {{-- NAMA --}}
                    <div class="md:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Sekolah <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $school->name) }}"
                               required
                               placeholder="Masukkan nama sekolah"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JENJANG --}}
                    <div>
                        <label for="level" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jenjang Pendidikan <span class="text-red-500">*</span>
                        </label>

                        <select name="level" id="level" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Jenjang</option>
                            @foreach([
                                'TK' => 'TK / Sederajat',
                                'SD' => 'SD / Sederajat',
                                'SMP' => 'SMP / Sederajat',
                                'SMA' => 'SMA / Sederajat',
                                'SMK' => 'SMK',
                                'UNIVERSITAS' => 'Universitas'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('level', $school->level) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('level')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                            Status Sekolah <span class="text-red-500">*</span>
                        </label>

                        <select name="status" id="status" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Status</option>
                            <option value="NEGERI" {{ old('status', $school->status) == 'NEGERI' ? 'selected' : '' }}>
                                Negeri
                            </option>
                            <option value="SWASTA" {{ old('status', $school->status) == 'SWASTA' ? 'selected' : '' }}>
                                Swasta
                            </option>
                        </select>

                        @error('status')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- AKREDITASI --}}
                    <div>
                        <label for="accreditation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Akreditasi
                        </label>

                        <select name="accreditation" id="accreditation"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Akreditasi</option>

                            @foreach([
                                'A' => 'A',
                                'B' => 'B',
                                'C' => 'C',
                                'BAIK' => 'Baik',
                                'BAIK SEKALI' => 'Baik Sekali'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('accreditation', $school->accreditation) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('accreditation')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- FOTO --}}
                    <div>
                        <label for="photo" class="mb-2 block text-sm font-semibold text-slate-700">
                            Foto Sekolah
                        </label>

                        <div class="mb-3">
                            <div class="flex items-start gap-3">
                                <img id="photoPreview"
                                     src="{{ $school->photo ? asset('storage/'.$school->photo) : '' }}"
                                     alt="Preview foto sekolah"
                                     class="{{ $school->photo ? '' : 'hidden' }} h-24 w-32 rounded-xl border border-slate-200 object-cover">

                                <div id="photoEmpty"
                                     class="{{ $school->photo ? 'hidden' : '' }} flex h-24 w-32 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-3xl">
                                    📚
                                </div>

                                <div class="pt-1">
                                    <p class="text-sm font-medium text-slate-700">
                                        Foto saat ini
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Pilih foto baru jika ingin menggantinya.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <input type="file"
                               name="photo"
                               id="photo"
                               accept="image/jpeg,image/png,image/webp"
                               class="block w-full rounded-xl border border-slate-200 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">

                        <p class="mt-2 text-xs text-slate-400">
                            JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('photo')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- LOKASI --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Lokasi Sekolah
                        </h3>
                        <p class="text-xs text-slate-400">
                            Tentukan wilayah administratif dan alamat sekolah.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-3">

                    {{-- KOTA --}}
                    <div>
                        <label for="city_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kota / Kabupaten <span class="text-red-500">*</span>
                        </label>

                        <select name="city_id" id="city_id" required
                                data-original="{{ $school->city_id }}"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Kota</option>

                            @foreach($cities as $city)
                                <option value="{{ $city->id }}"
                                    {{ old('city_id', $school->city_id) == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('city_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KECAMATAN --}}
                    <div>
                        <label for="district_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kecamatan <span class="text-red-500">*</span>
                        </label>

                        <select name="district_id" id="district_id" required
                                data-original="{{ $school->district_id }}"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Kecamatan</option>

                            @foreach($districts as $district)
                                <option value="{{ $district->id }}"
                                    {{ old('district_id', $school->district_id) == $district->id ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('district_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KELURAHAN --}}
                    <div>
                        <label for="village_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kelurahan <span class="text-red-500">*</span>
                        </label>

                        <select name="village_id" id="village_id" required
                                data-original="{{ $school->village_id }}"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Kelurahan</option>

                            @foreach($villages as $village)
                                <option value="{{ $village->id }}"
                                    {{ old('village_id', $school->village_id) == $village->id ? 'selected' : '' }}>
                                    {{ $village->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('village_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div class="md:col-span-3">
                        <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat Lengkap
                        </label>

                        <textarea name="address"
                                  id="address"
                                  rows="3"
                                  placeholder="Masukkan nama jalan, nomor, RT/RW, dan informasi alamat lainnya."
                                  class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $school->address) }}</textarea>

                        @error('address')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- INFORMASI TAMBAHAN --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Tambahan
                        </h3>
                        <p class="text-xs text-slate-400">
                            Informasi online, koordinat, dan deskripsi sekolah.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    {{-- GOOGLE MAPS --}}
                    <div>
                        <label for="google_maps" class="mb-2 block text-sm font-semibold text-slate-700">
                            Link Google Maps
                        </label>

                        <input type="url"
                               name="google_maps"
                               id="google_maps"
                               value="{{ old('google_maps', $school->google_maps) }}"
                               placeholder="https://maps.google.com/..."
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('google_maps')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- WEBSITE --}}
                    <div>
                        <label for="website" class="mb-2 block text-sm font-semibold text-slate-700">
                            Website Sekolah
                        </label>

                        <input type="url"
                               name="website"
                               id="website"
                               value="{{ old('website', $school->website) }}"
                               placeholder="https://www.contoh.sch.id"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('website')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LATITUDE --}}
                    <div>
                        <label for="latitude" class="mb-2 block text-sm font-semibold text-slate-700">
                            Latitude
                        </label>

                        <input type="number"
                               step="any"
                               name="latitude"
                               id="latitude"
                               value="{{ old('latitude', $school->latitude) }}"
                               placeholder="Contoh: -6.402484"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('latitude')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LONGITUDE --}}
                    <div>
                        <label for="longitude" class="mb-2 block text-sm font-semibold text-slate-700">
                            Longitude
                        </label>

                        <input type="number"
                               step="any"
                               name="longitude"
                               id="longitude"
                               value="{{ old('longitude', $school->longitude) }}"
                               placeholder="Contoh: 106.794243"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('longitude')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Deskripsi Sekolah
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  placeholder="Tuliskan informasi tambahan mengenai sekolah..."
                                  class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $school->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:justify-end">

                <a href="{{ route('admin.schools.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        id="submitButton"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const citySelect = document.getElementById('city_id');
            const districtSelect = document.getElementById('district_id');
            const villageSelect = document.getElementById('village_id');

            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');
            const photoEmpty = document.getElementById('photoEmpty');

            /*
            |--------------------------------------------------------------------------
            | PREVIEW FOTO
            |--------------------------------------------------------------------------
            */

            photoInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('File yang dipilih harus berupa gambar.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    photoPreview.src = event.target.result;
                    photoPreview.classList.remove('hidden');
                    photoEmpty.classList.add('hidden');
                };

                reader.readAsDataURL(file);
            });

            /*
            |--------------------------------------------------------------------------
            | HELPER DROPDOWN
            |--------------------------------------------------------------------------
            */

            function resetDistricts(message = 'Pilih Kecamatan') {
                districtSelect.innerHTML =
                    `<option value="">${message}</option>`;
                districtSelect.disabled = message !== 'Pilih Kecamatan';
            }

            function resetVillages(message = 'Pilih Kelurahan') {
                villageSelect.innerHTML =
                    `<option value="">${message}</option>`;
                villageSelect.disabled = message !== 'Pilih Kelurahan';
            }

            async function loadDistricts(cityId, selectedId = '') {
                if (!cityId) {
                    resetDistricts();
                    resetVillages();
                    return;
                }

                districtSelect.innerHTML =
                    '<option value="">Memuat kecamatan...</option>';
                districtSelect.disabled = true;
                resetVillages();

                try {
                    const response = await fetch(
                        `/locations/cities/${cityId}/districts`
                    );

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data kecamatan.');
                    }

                    const data = await response.json();

                    districtSelect.innerHTML =
                        '<option value="">Pilih Kecamatan</option>';

                    data.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;

                        if (String(district.id) === String(selectedId)) {
                            option.selected = true;
                        }

                        districtSelect.appendChild(option);
                    });

                    districtSelect.disabled = false;

                } catch (error) {
                    console.error(error);
                    districtSelect.innerHTML =
                        '<option value="">Gagal memuat kecamatan</option>';
                }
            }

            async function loadVillages(districtId, selectedId = '') {
                if (!districtId) {
                    resetVillages();
                    return;
                }

                villageSelect.innerHTML =
                    '<option value="">Memuat kelurahan...</option>';
                villageSelect.disabled = true;

                try {
                    const response = await fetch(
                        `/locations/districts/${districtId}/villages`
                    );

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data kelurahan.');
                    }

                    const data = await response.json();

                    villageSelect.innerHTML =
                        '<option value="">Pilih Kelurahan</option>';

                    data.forEach(village => {
                        const option = document.createElement('option');
                        option.value = village.id;
                        option.textContent = village.name;

                        if (String(village.id) === String(selectedId)) {
                            option.selected = true;
                        }

                        villageSelect.appendChild(option);
                    });

                    villageSelect.disabled = false;

                } catch (error) {
                    console.error(error);
                    villageSelect.innerHTML =
                        '<option value="">Gagal memuat kelurahan</option>';
                }
            }

            /*
            |--------------------------------------------------------------------------
            | KOTA BERUBAH
            |--------------------------------------------------------------------------
            */

            citySelect.addEventListener('change', function () {
                loadDistricts(this.value);
            });

            /*
            |--------------------------------------------------------------------------
            | KECAMATAN BERUBAH
            |--------------------------------------------------------------------------
            */

            districtSelect.addEventListener('change', function () {
                loadVillages(this.value);
            });

            /*
            |--------------------------------------------------------------------------
            | PULIHKAN PILIHAN LAMA SETELAH VALIDASI
            |--------------------------------------------------------------------------
            */

            const originalCity = citySelect.dataset.original;
            const originalDistrict = districtSelect.dataset.original;

            const selectedCity = citySelect.value;
            const selectedDistrict = districtSelect.value;
            const selectedVillage = villageSelect.value;

            if (selectedCity && selectedCity !== originalCity) {
                loadDistricts(selectedCity, selectedDistrict)
                    .then(() => {
                        if (selectedDistrict) {
                            loadVillages(selectedDistrict, selectedVillage);
                        }
                    });
            } else if (selectedDistrict && selectedDistrict !== originalDistrict) {
                loadVillages(selectedDistrict, selectedVillage);
            }

        });
    </script>

</x-admin-layout>
