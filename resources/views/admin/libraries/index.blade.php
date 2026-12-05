
<x-admin-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Data Perpustakaan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola informasi perpustakaan yang tersedia di TemuPendidikan.
                </p>
            </div>

            <a
                href="{{ route('admin.libraries.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
            >
                <span class="text-lg">+</span>
                Tambah Perpustakaan
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Perpustakaan</p>
                <h3 class="mt-2 text-3xl font-bold text-indigo-600">
                    {{ number_format($libraries->total()) }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    Data perpustakaan terdaftar
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Ditampilkan</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                    {{ $libraries->count() }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    Data pada halaman ini
                </p>
            </div>

        </div>

        {{-- PENCARIAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <form
                method="GET"
                action="{{ route('admin.libraries.index') }}"
                class="flex flex-col gap-3 sm:flex-row"
            >
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, alamat, kota, atau kecamatan..."
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Cari
                </button>

                <a
                    href="{{ route('admin.libraries.index') }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Reset
                </a>
            </form>

        </div>

        {{-- TABEL --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="font-bold text-slate-800">
                    Daftar Perpustakaan
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi perpustakaan yang telah ditambahkan admin.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1150px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Foto</th>
                            <th class="px-5 py-4">Nama Perpustakaan</th>
                            <th class="px-5 py-4">Alamat</th>
                            <th class="px-5 py-4">Kota/Kabupaten</th>
                            <th class="px-5 py-4">Kecamatan</th>
                            <th class="px-5 py-4">Telepon</th>
                            <th class="px-5 py-4">Website</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($libraries as $library)

                            <tr class="transition hover:bg-slate-50">

                                {{-- FOTO --}}
                                <td class="px-5 py-4">
                                    @if($library->photo)
                                        <img
                                            src="{{ asset('storage/' . $library->photo) }}"
                                            alt="{{ $library->name }}"
                                            class="h-14 w-16 rounded-lg object-cover"
                                        >
                                    @else
                                        <div class="flex h-14 w-16 items-center justify-center rounded-lg bg-indigo-50 text-2xl">
                                            📚
                                        </div>
                                    @endif
                                </td>

                                {{-- NAMA --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $library->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        ID: {{ $library->id }}
                                    </p>
                                </td>

                                {{-- ALAMAT --}}
                                <td class="max-w-xs px-5 py-4 text-slate-600">
                                    {{ $library->address }}
                                </td>

                                {{-- KOTA --}}
                                <td class="px-5 py-4">
                                    @if($library->city)
                                        <span class="inline-flex rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700">
                                            {{ $library->city }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                {{-- KECAMATAN --}}
                                <td class="px-5 py-4">
                                    @if($library->district)
                                        <span class="inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                            {{ $library->district }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                {{-- TELEPON --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $library->phone ?? '-' }}
                                </td>

                                {{-- WEBSITE --}}
                                <td class="px-5 py-4">
                                    @if($library->website)
                                        <a
                                            href="{{ $library->website }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-indigo-600 hover:underline"
                                        >
                                            Kunjungi
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('admin.libraries.show', $library) }}"
                                            class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-100"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('admin.libraries.edit', $library) }}"
                                            class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-600 hover:bg-amber-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.libraries.destroy', $library) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus perpustakaan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-100"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-5 py-16 text-center">

                                    <div class="text-5xl">📚</div>

                                    <p class="mt-4 font-semibold text-slate-700">
                                        Belum Ada Data Perpustakaan
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Silakan tambahkan data perpustakaan terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route('admin.libraries.create') }}"
                                        class="mt-4 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                                    >
                                        Tambah Perpustakaan
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($libraries->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $libraries->links() }}
                </div>
            @endif

        </div>

    </div>

</x-admin-layout>
