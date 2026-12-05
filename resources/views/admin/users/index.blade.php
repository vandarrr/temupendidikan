
<x-admin-layout>

    <div class="space-y-7">

        {{-- HEADER HALAMAN --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-8 w-1 rounded-full bg-indigo-600"></span>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                        Manajemen Data Pengguna
                    </h2>
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Kelola akun, informasi, dan hak akses pengguna TemuPendidikan.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3">
                <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-8a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                </svg>

                <span class="text-sm font-semibold text-indigo-700">
                    Administrasi Pengguna
                </span>
            </div>
        </div>


        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
                </svg>

                <p>{{ session('success') }}</p>
            </div>
        @endif


        {{-- NOTIFIKASI ERROR --}}
        @if (session('error'))
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                </svg>

                <p>{{ session('error') }}</p>
            </div>
        @endif


        {{-- VALIDASI --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <div class="mb-2 flex items-center gap-2 font-semibold">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                    Terjadi kesalahan
                </div>

                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- STATISTIK PENGGUNA --}}
        <section>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">
                    Ringkasan Pengguna
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi jumlah akun yang terdaftar dalam sistem.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- TOTAL PENGGUNA --}}
                <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Total Pengguna
                            </p>

                            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                {{ number_format($totalUsers) }}
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                Seluruh akun terdaftar
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-100">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-8a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                            </svg>
                        </div>
                    </div>
                </div>


                {{-- TOTAL ADMIN --}}
                <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Administrator
                            </p>

                            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                {{ number_format($totalAdmins) }}
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                Akun dengan hak akses admin
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition group-hover:bg-purple-100">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z"/>
                            </svg>
                        </div>
                    </div>
                </div>


                {{-- TOTAL USER --}}
                <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Pengguna
                            </p>

                            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                {{ number_format($totalRegularUsers) }}
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                Akun dengan hak akses pengguna
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm5 13v-2a4 4 0 0 0-3-3.87m-1-11.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        {{-- PENCARIAN DAN FILTER --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="mb-5">
                <h3 class="font-bold text-slate-800">
                    Pencarian dan Filter
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Temukan pengguna berdasarkan nama, email, atau hak akses.
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('admin.users.index') }}"
                class="grid grid-cols-1 gap-4 lg:grid-cols-12"
            >

                {{-- PENCARIAN --}}
                <div class="lg:col-span-7">
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                        Cari Pengguna
                    </label>

                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Masukkan nama atau email pengguna..."
                            class="w-full rounded-xl border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>
                </div>


                {{-- FILTER ROLE --}}
                <div class="lg:col-span-3">
                    <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                        Filter Hak Akses
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="w-full rounded-xl border-slate-200 py-3 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Role</option>

                        <option value="admin" @selected(request('role') === 'admin')>
                            Administrator
                        </option>

                        <option value="user" @selected(request('role') === 'user')>
                            Pengguna
                        </option>
                    </select>
                </div>


                {{-- TOMBOL --}}
                <div class="flex items-end gap-2 lg:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                        </svg>
                        Cari
                    </button>

                    <a
                        href="{{ route('admin.users.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        title="Reset filter"
                    >
                        Reset
                    </a>
                </div>

            </form>
        </section>


        {{-- TABEL PENGGUNA --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Daftar Pengguna
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi akun dan pengaturan hak akses pengguna.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center rounded-xl bg-slate-100 px-4 py-2">
                    <span class="text-sm text-slate-500">
                        Total hasil:
                    </span>

                    <span class="ml-1.5 text-sm font-bold text-slate-800">
                        {{ number_format($users->total()) }}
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
                                Informasi Pengguna
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Hak Akses
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Ubah Role
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($users as $index => $user)

                            <tr class="transition hover:bg-slate-50">

                                {{-- NOMOR --}}
                                <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-500">
                                    {{ $users->firstItem() + $index }}
                                </td>


                                {{-- INFORMASI PENGGUNA --}}
                                <td class="whitespace-nowrap px-6 py-5">
                                    <div class="flex items-center gap-3">

                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full
                                            {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }}
                                            text-sm font-bold uppercase"
                                        >
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-800">
                                                {{ $user->name }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $user->email }}
                                            </p>

                                            @if ($user->id === auth()->id())
                                                <span class="mt-1 inline-flex items-center rounded-md bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-600">
                                                    Akun Anda
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </td>


                                {{-- ROLE --}}
                                <td class="whitespace-nowrap px-6 py-5">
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
                                </td>


                                {{-- UBAH ROLE --}}
                                <td class="whitespace-nowrap px-6 py-5">
                                    @if ($user->id !== auth()->id())

                                        <form
                                            action="{{ route('admin.users.updateRole', $user) }}"
                                            method="POST"
                                            class="flex items-center gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="role"
                                                aria-label="Ubah role {{ $user->name }}"
                                                class="rounded-lg border-slate-200 py-2 pl-3 pr-8 text-xs font-medium text-slate-700 focus:border-indigo-500 focus:ring-indigo-500"
                                            >
                                                <option value="user" @selected($user->role === 'user')>
                                                    Pengguna
                                                </option>

                                                <option value="admin" @selected($user->role === 'admin')>
                                                    Admin
                                                </option>
                                            </select>

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                                            >
                                                Simpan
                                            </button>
                                        </form>

                                    @else

                                        <span class="text-xs italic text-slate-400">
                                            Tidak dapat diubah
                                        </span>

                                    @endif
                                </td>


                                {{-- AKSI --}}
                                <td class="whitespace-nowrap px-6 py-5 text-center">

                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('admin.users.show', $user) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                        >
                                            Detail
                                        </a>

                                        @if ($user->id !== auth()->id())

                                            <form
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna {{ addslashes($user->name) }}? Data pengguna yang dihapus tidak dapat dikembalikan.')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5V4H2v16h5m10-8a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-bold text-slate-800">
                                        Pengguna tidak ditemukan
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Coba gunakan kata kunci atau filter yang berbeda.
                                    </p>

                                    <a
                                        href="{{ route('admin.users.index') }}"
                                        class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                    >
                                        Tampilkan Semua Pengguna
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if ($users->hasPages())

                <div class="flex flex-col justify-between gap-3 border-t border-slate-100 px-6 py-4 sm:flex-row sm:items-center">

                    <p class="text-sm text-slate-500">
                        Menampilkan
                        <span class="font-semibold text-slate-700">
                            {{ $users->firstItem() ?? 0 }}
                        </span>
                        sampai
                        <span class="font-semibold text-slate-700">
                            {{ $users->lastItem() ?? 0 }}
                        </span>
                        dari
                        <span class="font-semibold text-slate-700">
                            {{ $users->total() }}
                        </span>
                        pengguna
                    </p>

                    <div>
                        {{ $users->links() }}
                    </div>

                </div>

            @endif

        </section>

    </div>

</x-admin-layout>
