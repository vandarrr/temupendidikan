
<x-admin-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="rounded-lg bg-indigo-100 p-2 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>

                    <h2 class="text-xl font-bold text-slate-800">
                        Detail Aktivitas
                    </h2>
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Informasi lengkap aktivitas pengguna TemuPendidikan.
                </p>
            </div>

            <a href="{{ route('admin.activity-logs.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">

                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Kembali
            </a>
        </div>
    </x-slot>

    @php
        $properties = $activityLog->properties ?? [];

        $activityStyles = [
            'login' => [
                'label' => 'Login',
                'color' => 'bg-emerald-100 text-emerald-700',
                'icon' => 'login',
            ],
            'logout' => [
                'label' => 'Logout',
                'color' => 'bg-slate-100 text-slate-700',
                'icon' => 'logout',
            ],
            'favorite_added' => [
                'label' => 'Favorite Added',
                'color' => 'bg-pink-100 text-pink-700',
                'icon' => 'favorite',
            ],
            'favorite_removed' => [
                'label' => 'Favorite Removed',
                'color' => 'bg-rose-100 text-rose-700',
                'icon' => 'favorite',
            ],
            'user_updated' => [
                'label' => 'User Updated',
                'color' => 'bg-blue-100 text-blue-700',
                'icon' => 'user',
            ],
            'user_role_updated' => [
                'label' => 'Role Updated',
                'color' => 'bg-violet-100 text-violet-700',
                'icon' => 'shield',
            ],
            'user_deleted' => [
                'label' => 'User Deleted',
                'color' => 'bg-red-100 text-red-700',
                'icon' => 'delete',
            ],
        ];

        $activity = $activityStyles[$activityLog->action] ?? [
            'label' => ucfirst(str_replace('_', ' ', $activityLog->action)),
            'color' => 'bg-amber-100 text-amber-700',
            'icon' => 'activity',
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-6">

        {{-- RINGKASAN AKTIVITAS --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6 text-white sm:p-8">

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/20">

                            @if($activityLog->action === 'login')
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-5-4l4-5m0 0l-4-5m4 5H3"/>
                                </svg>
                            @elseif($activityLog->action === 'logout')
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4m7 14l5-5m0 0l-5-5m5 5H9"/>
                                </svg>
                            @elseif(str_starts_with($activityLog->action, 'favorite_'))
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 00-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 00-.1-7.8z"/>
                                </svg>
                            @else
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif

                        </div>

                        <div>
                            <p class="text-sm text-indigo-100">
                                Jenis Aktivitas
                            </p>

                            <h3 class="mt-1 text-2xl font-bold">
                                {{ $activity['label'] }}
                            </h3>

                            <p class="mt-1 text-sm text-indigo-100">
                                Aktivitas ID #{{ $activityLog->id }}
                            </p>
                        </div>

                    </div>

                    <div class="rounded-xl bg-white/15 px-5 py-3">
                        <p class="text-xs text-indigo-100">
                            Tanggal Aktivitas
                        </p>

                        <p class="mt-1 font-semibold">
                            {{ $activityLog->created_at->format('d M Y') }}
                        </p>

                        <p class="text-sm text-indigo-100">
                            {{ $activityLog->created_at->format('H:i:s') }} WIB
                        </p>
                    </div>

                </div>

            </div>

            <div class="p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Deskripsi Aktivitas
                </p>

                <p class="mt-2 leading-relaxed text-slate-700">
                    {{ $activityLog->description }}
                </p>
            </div>

        </div>


        {{-- INFORMASI PENGGUNA DAN OBJEK --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- INFORMASI PENGGUNA --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 110 8m4 5v-2a4 4 0 00-3-3.87M10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Pengguna
                        </h3>
                        <p class="text-xs text-slate-500">
                            Identitas pelaku aktivitas
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <p class="text-xs text-slate-400">Nama Pengguna</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $activityLog->actor_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Email</p>
                        <p class="mt-1 break-all text-sm text-slate-700">
                            {{ $activityLog->actor_email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">User ID</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $activityLog->user_id ?? 'Tidak tersedia' }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- INFORMASI OBJEK --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-violet-50 p-3 text-violet-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Objek
                        </h3>
                        <p class="text-xs text-slate-500">
                            Data yang berkaitan dengan aktivitas
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <p class="text-xs text-slate-400">Subject Type</p>
                        <p class="mt-1 break-all text-sm text-slate-700">
                            {{ $activityLog->subject_type ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Subject ID</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $activityLog->subject_id ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- INFORMASI PERANGKAT --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Informasi Perangkat
                    </h3>
                    <p class="text-xs text-slate-500">
                        Informasi koneksi dan browser pengguna
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs text-slate-400">IP Address</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $activityLog->ip_address ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Waktu Aktivitas</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $activityLog->created_at->format('d F Y, H:i:s') }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-400">
                        Browser / User Agent
                    </p>

                    <p class="mt-2 break-all rounded-xl bg-slate-50 p-4 text-xs leading-relaxed text-slate-600">
                        {{ $activityLog->user_agent ?? '-' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- PROPERTIES --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center gap-3 border-b border-slate-100 p-6">

                <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M8 9l3 3-3 3m5 0h3M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Data Tambahan
                    </h3>
                    <p class="text-xs text-slate-500">
                        Properties aktivitas dalam format JSON
                    </p>
                </div>

            </div>

            <div class="p-6">

                @if(!empty($properties))

                    <div class="overflow-x-auto rounded-xl bg-slate-900 p-5">
                        <pre class="text-sm leading-relaxed text-emerald-300">{{ json_encode($properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                    </div>

                @else

                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                        <p class="font-medium text-slate-600">
                            Tidak Ada Data Tambahan
                        </p>
                        <p class="mt-1 text-sm text-slate-400">
                            Aktivitas ini tidak menyimpan properties tambahan.
                        </p>
                    </div>

                @endif

            </div>

        </div>


        {{-- TOMBOL KEMBALI --}}
        <div class="flex justify-end pb-4">

            <a href="{{ route('admin.activity-logs.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Kembali ke Riwayat Aktivitas
            </a>

        </div>

    </div>

</x-admin-layout>
