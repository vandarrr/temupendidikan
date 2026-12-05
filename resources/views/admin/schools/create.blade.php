
<x-admin-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-slate-800">
                Tambah Sekolah
            </h2>
            <p class="text-sm text-slate-500">
                Tambahkan informasi sekolah baru ke TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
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
                    <span class="text-indigo-600">Tambah Sekolah</span>
                </div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Tambah Data Sekolah
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Lengkapi informasi sekolah pada formulir berikut.
                </p>
            </div>

            <a href="{{ route('admin.schools.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-red-800">
                            Data belum dapat disimpan
                        </h3>
                        <p class="mt-1 text-sm text-red-600">
                            Periksa kembali beberapa kolom berikut:
                        </p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.schools.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="schoolForm">

            @csrf

            {{-- INFORMASI DASAR --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Informasi Dasar</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Informasi utama mengenai identitas sekolah.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Sekolah <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: SMK Citra Negara"
                               required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 @error('name') border-red-400 @enderror">
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="level" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jenjang Pendidikan <span class="text-red-500">*</span>
                        </label>
                        <select name="level" id="level" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Pilih Jenjang</option>
                            @foreach ([
                                'TK' => 'TK / Sederajat',
                                'SD' => 'SD / Sederajat',
                                'SMP' => 'SMP / Sederajat',
                                'SMA' => 'SMA / Sederajat',
                                'SMK' => 'SMK',
                                'UNIVERSITAS' => 'Universitas'
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('level') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('level')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                            Status Sekolah <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Pilih Status</option>
                            <option value="NEGERI" @selected(old('status') == 'NEGERI')>Negeri</option>
                            <option value="SWASTA" @selected(old('status') == 'SWASTA')>Swasta</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="accreditation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Akreditasi
                        </label>
                        <select name="accreditation" id="accreditation"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Pilih Akreditasi</option>
                            @foreach (['A', 'B', 'C', 'BAIK', 'BAIK SEKALI'] as $value)
                                <option value="{{ $value }}" @selected(old('accreditation') == $value)>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('accreditation')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- FOTO --}}
                    <div>
                        <label for="photo" class="mb-2 block text-sm font-semibold text-slate-700">
                            Foto Sekolah
                        </label>

                        <input type="file"
                               name="photo"
                               id="photo"
                               accept="image/jpeg,image/png,image/webp"
                               class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">

                        <p class="mt-2 text-xs text-slate-400">
                            JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('photo')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <div id="photoPreviewContainer" class="mt-4 hidden">
                            <p class="mb-2 text-xs font-semibold text-slate-500">Preview Foto</p>
                            <img id="photoPreview"
                                 src=""
                                 alt="Preview foto sekolah"
                                 class="h-36 w-full rounded-xl border border-slate-200 object-cover sm:w-64">
                        </div>
                    </div>

                </div>
            </section>

            {{-- LOKASI SEKOLAH --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Lokasi Sekolah</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Tentukan wilayah administratif dan alamat sekolah.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-6">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                        <div>
                            <label for="city_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kota / Kabupaten <span class="text-red-500">*</span>
                            </label>
                            <select name="city_id" id="city_id" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                <option value="">Pilih Kota</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @selected(old('city_id') == $city->id)>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="district_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kecamatan <span class="text-red-500">*</span>
                            </label>
                            <select name="district_id" id="district_id" required disabled
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 disabled:cursor-not-allowed disabled:text-slate-400">
                                <option value="">Pilih Kecamatan</option>
                            </select>
                            @error('district_id')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="village_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kelurahan <span class="text-red-500">*</span>
                            </label>
                            <select name="village_id" id="village_id" required disabled
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 disabled:cursor-not-allowed disabled:text-slate-400">
                                <option value="">Pilih Kelurahan</option>
                            </select>
                            @error('village_id')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address"
                                  id="address"
                                  rows="3"
                                  required
                                  placeholder="Masukkan nama jalan, nomor, RT/RW, dan informasi alamat lainnya."
                                  class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- INFORMASI TAMBAHAN --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Informasi Tambahan</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Informasi online, koordinat, dan deskripsi sekolah.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div>
                        <label for="google_maps" class="mb-2 block text-sm font-semibold text-slate-700">
                            Link Google Maps
                        </label>
                        <input type="url"
                               name="google_maps"
                               id="google_maps"
                               value="{{ old('google_maps') }}"
                               placeholder="https://maps.google.com/..."
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('google_maps')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="website" class="mb-2 block text-sm font-semibold text-slate-700">
                            Website Sekolah
                        </label>
                        <input type="url"
                               name="website"
                               id="website"
                               value="{{ old('website') }}"
                               placeholder="https://www.contoh.sch.id"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('website')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="latitude" class="mb-2 block text-sm font-semibold text-slate-700">
                            Latitude
                        </label>
                        <input type="number"
                               step="any"
                               name="latitude"
                               id="latitude"
                               value="{{ old('latitude') }}"
                               placeholder="Contoh: -6.402484"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('latitude')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="longitude" class="mb-2 block text-sm font-semibold text-slate-700">
                            Longitude
                        </label>
                        <input type="number"
                               step="any"
                               name="longitude"
                               id="longitude"
                               value="{{ old('longitude') }}"
                               placeholder="Contoh: 106.794243"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('longitude')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Deskripsi Sekolah
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  placeholder="Tuliskan informasi tambahan mengenai sekolah..."
                                  class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-col-reverse justify-end gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row">

                <a href="{{ route('admin.schools.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Data Sekolah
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

            const oldCity = @json(old('city_id'));
            const oldDistrict = @json(old('district_id'));
            const oldVillage = @json(old('village_id'));

            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');
            const photoPreviewContainer = document.getElementById('photoPreviewContainer');

            async function loadDistricts(cityId, selectedDistrict = null) {
                districtSelect.innerHTML = '<option value="">Memuat kecamatan...</option>';
                districtSelect.disabled = true;

                villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                villageSelect.disabled = true;

                if (!cityId) {
                    districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                    return;
                }

                try {
                    const response = await fetch(`/locations/cities/${cityId}/districts`);

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data kecamatan');
                    }

                    const data = await response.json();

                    districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';

                    data.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        option.selected = String(district.id) === String(selectedDistrict);
                        districtSelect.appendChild(option);
                    });

                    districtSelect.disabled = false;

                    if (selectedDistrict) {
                        await loadVillages(selectedDistrict, oldVillage);
                    }

                } catch (error) {
                    console.error(error);
                    districtSelect.innerHTML = '<option value="">Gagal memuat kecamatan</option>';
                }
            }

            async function loadVillages(districtId, selectedVillage = null) {
                villageSelect.innerHTML = '<option value="">Memuat kelurahan...</option>';
                villageSelect.disabled = true;

                if (!districtId) {
                    villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                    return;
                }

                try {
                    const response = await fetch(`/locations/districts/${districtId}/villages`);

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data kelurahan');
                    }

                    const data = await response.json();

                    villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';

                    data.forEach(village => {
                        const option = document.createElement('option');
                        option.value = village.id;
                        option.textContent = village.name;
                        option.selected = String(village.id) === String(selectedVillage);
                        villageSelect.appendChild(option);
                    });

                    villageSelect.disabled = false;

                } catch (error) {
                    console.error(error);
                    villageSelect.innerHTML = '<option value="">Gagal memuat kelurahan</option>';
                }
            }

            citySelect.addEventListener('change', function () {
                loadDistricts(this.value);
            });

            districtSelect.addEventListener('change', function () {
                loadVillages(this.value);
            });

            // Pulihkan pilihan lokasi jika validasi sebelumnya gagal.
            if (oldCity) {
                loadDistricts(oldCity, oldDistrict);
            }

            // Preview foto sebelum diunggah.
            photoInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    photoPreviewContainer.classList.add('hidden');
                    photoPreview.removeAttribute('src');
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Silakan pilih file gambar.');
                    this.value = '';
                    photoPreviewContainer.classList.add('hidden');
                    return;
                }

                photoPreview.src = URL.createObjectURL(file);
                photoPreviewContainer.classList.remove('hidden');
            });

        });
    </script>

</x-admin-layout>
