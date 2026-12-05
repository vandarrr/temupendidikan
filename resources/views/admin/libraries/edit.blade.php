
<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Perpustakaan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi {{ $library->name }}.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ route('admin.libraries.update', $library) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="font-bold text-slate-800">Informasi Perpustakaan</h3>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Perpustakaan *
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name', $library->name) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Alamat Lengkap *
                    </label>
                    <textarea name="address" rows="3"
                              class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                              required>{{ old('address', $library->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- LOKASI ADMINISTRATIF --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="font-bold text-slate-800">Wilayah Perpustakaan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih kota/kabupaten, kecamatan, dan kelurahan/desa.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div>
                        <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kota/Kabupaten
                        </label>
                        <select id="city" name="city"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Memuat kota/kabupaten...</option>
                        </select>
                        @error('city')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="district" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kecamatan
                        </label>
                        <select id="district" name="district" disabled
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-slate-100">
                            <option value="">Pilih kota/kabupaten terlebih dahulu</option>
                        </select>
                        @error('district')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="village" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kelurahan/Desa
                        </label>
                        <select id="village" name="village" disabled
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-slate-100">
                            <option value="">Pilih kecamatan terlebih dahulu</option>
                        </select>
                        @error('village')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- LOKASI --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="font-bold text-slate-800">Lokasi Perpustakaan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Perbarui koordinat dan tautan Google Maps jika diperlukan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Latitude</label>
                        <input type="number" step="any" name="latitude"
                               value="{{ old('latitude', $library->latitude) }}"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('latitude')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Longitude</label>
                        <input type="number" step="any" name="longitude"
                               value="{{ old('longitude', $library->longitude) }}"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('longitude')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Link Google Maps</label>
                    <input type="url" name="google_maps_url"
                           value="{{ old('google_maps_url', $library->google_maps_url) }}"
                           placeholder="https://maps.google.com/..."
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('google_maps_url')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONTAK DAN OPERASIONAL --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="font-bold text-slate-800">Kontak dan Operasional</h3>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Nomor Telepon</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $library->phone) }}"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('phone')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Website</label>
                        <input type="url" name="website"
                               value="{{ old('website', $library->website) }}"
                               placeholder="https://contoh.go.id"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('website')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Jam Operasional</label>
                    <input type="text" name="opening_hours"
                           value="{{ old('opening_hours', $library->opening_hours) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('opening_hours')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- FOTO --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="font-bold text-slate-800">Foto Perpustakaan</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Kosongkan jika tidak ingin mengganti foto.
                    </p>
                </div>

                @if($library->photo)
                    <div>
                        <p class="mb-2 text-sm font-medium text-slate-700">Foto Saat Ini</p>
                        <img src="{{ asset('storage/' . $library->photo) }}"
                             alt="{{ $library->name }}"
                             class="h-40 w-64 rounded-xl object-cover">
                    </div>
                @endif

                <div>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full rounded-xl border border-slate-300 p-3 text-sm">
                    @error('photo')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi Perpustakaan
                    </label>
                    <textarea name="description" rows="5"
                              class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $library->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.libraries.index') }}"
                       class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const citySelect = document.getElementById('city');
            const districtSelect = document.getElementById('district');
            const villageSelect = document.getElementById('village');

            const oldCity = @json(old('city', $library->city));
            const oldDistrict = @json(old('district', $library->district));
            const oldVillage = @json(old('village', $library->village));

            function setPlaceholder(select, text) {
                select.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                select.appendChild(option);
            }

            function addOptions(select, items, selectedName = '') {
                items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.textContent = item.name;
                    option.dataset.id = item.id;

                    if (item.name === selectedName) {
                        option.selected = true;
                    }

                    select.appendChild(option);
                });
            }

            async function fetchLocations(url) {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data wilayah.');
                }

                return await response.json();
            }

            async function loadDistricts(cityId, selectedDistrict = '') {
                setPlaceholder(districtSelect, 'Memuat kecamatan...');
                setPlaceholder(villageSelect, 'Pilih kecamatan terlebih dahulu');
                districtSelect.disabled = true;
                villageSelect.disabled = true;

                if (!cityId) {
                    setPlaceholder(districtSelect, 'Pilih kota/kabupaten terlebih dahulu');
                    return;
                }

                const districts = await fetchLocations(
                    `/locations/cities/${cityId}/districts`
                );

                setPlaceholder(districtSelect, 'Pilih Kecamatan');
                addOptions(districtSelect, districts, selectedDistrict);
                districtSelect.disabled = false;

                if (selectedDistrict) {
                    const selected = districtSelect.options[districtSelect.selectedIndex];
                    if (selected && selected.dataset.id) {
                        await loadVillages(selected.dataset.id, oldVillage);
                    }
                }
            }

            async function loadVillages(districtId, selectedVillage = '') {
                setPlaceholder(villageSelect, 'Memuat kelurahan/desa...');
                villageSelect.disabled = true;

                if (!districtId) {
                    setPlaceholder(villageSelect, 'Pilih kecamatan terlebih dahulu');
                    return;
                }

                const villages = await fetchLocations(
                    `/locations/districts/${districtId}/villages`
                );

                setPlaceholder(villageSelect, 'Pilih Kelurahan/Desa');
                addOptions(villageSelect, villages, selectedVillage);
                villageSelect.disabled = false;
            }

            citySelect.addEventListener('change', async function () {
                const selected = citySelect.options[citySelect.selectedIndex];

                try {
                    await loadDistricts(selected?.dataset.id || '');
                } catch (error) {
                    console.error(error);
                    setPlaceholder(districtSelect, 'Gagal memuat kecamatan');
                    setPlaceholder(villageSelect, 'Pilih kecamatan terlebih dahulu');
                }
            });

            districtSelect.addEventListener('change', async function () {
                const selected = districtSelect.options[districtSelect.selectedIndex];

                try {
                    await loadVillages(selected?.dataset.id || '');
                } catch (error) {
                    console.error(error);
                    setPlaceholder(villageSelect, 'Gagal memuat kelurahan/desa');
                }
            });

            async function initialize() {
                try {
                    const cities = await fetchLocations('/locations/cities');

                    setPlaceholder(citySelect, 'Pilih Kota/Kabupaten');
                    addOptions(citySelect, cities, oldCity);

                    if (oldCity) {
                        const selected = citySelect.options[citySelect.selectedIndex];
                        if (selected && selected.dataset.id) {
                            await loadDistricts(selected.dataset.id, oldDistrict);
                        }
                    }
                } catch (error) {
                    console.error(error);
                    setPlaceholder(citySelect, 'Gagal memuat kota/kabupaten');
                }
            }

            initialize();
        });
    </script>
</x-admin-layout>
