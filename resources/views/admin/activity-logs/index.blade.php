
<x-admin-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Riwayat Aktivitas
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pantau seluruh aktivitas pengguna TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Aktivitas</p>
                <h3 class="mt-2 text-3xl font-bold text-slate-800">
                    {{ number_format($logs->total()) }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    Sesuai hasil filter
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Jenis Aktivitas</p>
                <h3 class="mt-2 text-3xl font-bold text-indigo-600">
                    {{ $actions->count() }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    Jenis aktivitas tercatat
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Ditampilkan</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                    {{ $logs->count() }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    Aktivitas pada halaman ini
                </p>
            </div>

        </div>


        {{-- FILTER DAN PENCARIAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <form method="GET"
                  action="{{ route('admin.activity-logs.index') }}"
                  class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Aktivitas
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama, email, atau deskripsi..."
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Jenis Aktivitas
                    </label>

                    <select
                        name="action"
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Aktivitas</option>

                        @foreach($actions as $action)
                            <option
                                value="{{ $action }}"
                                @selected(request('action') === $action)
                            >
                                {{ ucfirst(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                
                <div class="flex flex-wrap items-end gap-2 md:col-span-2 lg:col-span-5">

                    {{-- Terapkan Filter --}}
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        Terapkan Filter
                    </button>

                    {{-- Reset Filter --}}
                    <a
                        href="{{ route('admin.activity-logs.index') }}"
                        class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Reset
                    </a>

                    {{-- Export Excel --}}
                    <a
                        href="{{ route('admin.activity-logs.export.excel', request()->query()) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M7 10l5 5m0 0l5-5m-5 5V3"
                            />
                        </svg>

                        Export Excel
                    </a>

                    {{-- Export PDF --}}
                    <a
                        href="{{ route('admin.activity-logs.export.pdf', request()->query()) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3M4 19h16"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 3h10l4 4v4M5 3v16h14v-5"
                            />
                        </svg>

                        Export PDF
                    </a>

                </div>

            </form>

        </div>


        {{-- TABEL RIWAYAT AKTIVITAS --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="font-bold text-slate-800">
                    Daftar Aktivitas Pengguna
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Aktivitas terbaru ditampilkan terlebih dahulu.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                        <tr>
                            <th class="px-5 py-4">Pengguna</th>
                            <th class="px-5 py-4">Aktivitas</th>
                            <th class="px-5 py-4">Deskripsi</th>
                            <th class="px-5 py-4">IP Address</th>
                            <th class="px-5 py-4">Waktu</th>
                            <th class="px-5 py-4 text-center">Detail</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($logs as $log)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4">

                                    <p class="font-semibold text-slate-800">
                                        {{ $log->actor_name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $log->actor_email ?? '-' }}
                                    </p>

                                </td>

                                <td class="px-5 py-4">

                                    @php
                                        $badgeColors = [
                                            'login' => 'bg-emerald-100 text-emerald-700',
                                            'logout' => 'bg-slate-100 text-slate-700',
                                            'favorite_added' => 'bg-pink-100 text-pink-700',
                                            'favorite_removed' => 'bg-rose-100 text-rose-700',
                                            'user_updated' => 'bg-blue-100 text-blue-700',
                                            'user_role_updated' => 'bg-violet-100 text-violet-700',
                                            'user_deleted' => 'bg-red-100 text-red-700',
                                        ];

                                        $color = $badgeColors[$log->action]
                                            ?? 'bg-amber-100 text-amber-700';
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $color }}">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>

                                </td>

                                <td class="max-w-md px-5 py-4 text-slate-600">
                                    {{ $log->description }}
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">

                                    <p class="font-medium text-slate-700">
                                        {{ $log->created_at->format('d/m/Y') }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $log->created_at->format('H:i:s') }}
                                    </p>

                                </td>


                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    <a
                                        href="{{ route('admin.activity-logs.show', $log) }}"
                                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100 hover:text-indigo-700"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"
                                            />
                                        </svg>

                                        Lihat Detail
                                    </a>
                                </td>


                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">

                                    <div class="text-slate-400">
                                        <p class="text-base font-semibold">
                                            Belum Ada Aktivitas
                                        </p>

                                        <p class="mt-1 text-sm">
                                            Tidak ditemukan aktivitas sesuai pencarian.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($logs->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $logs->links() }}
                </div>
            @endif

        </div>

    </div>

</x-admin-layout>
