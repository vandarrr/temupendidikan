
<x-admin-layout>

    <div class="mx-auto max-w-5xl space-y-7">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <div class="flex items-center gap-2">
                    <span class="h-8 w-1 rounded-full bg-indigo-600"></span>

                    <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                        Edit Data Pengguna
                    </h2>
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Perbarui informasi akun dan pengaturan pengguna TemuPendidikan.
                </p>
            </div>

            <a
                href="{{ route('admin.users.show', $user) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
                </svg>
                Kembali
            </a>

        </div>


        {{-- INFORMASI PENGGUNA --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="h-1.5 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-500"></div>

            <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl
                    {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }}
                    text-2xl font-bold uppercase"
                >
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="text-lg font-bold text-slate-800">
                        {{ $user->name }}
                    </h3>

                    <p class="mt-1 break-all text-sm text-slate-500">
                        {{ $user->email }}
                    </p>

                    <div class="mt-3">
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
                    </div>

                </div>

                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-xs text-slate-400">
                        Tanggal Bergabung
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </p>
                </div>

            </div>

        </section>


        {{-- NOTIFIKASI VALIDASI --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">

                <div class="flex items-center gap-2 text-sm font-bold text-red-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                    </svg>

                    Periksa kembali data yang dimasukkan.
                </div>

                <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        {{-- FORM EDIT --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="text-lg font-bold text-slate-800">
                    Informasi Akun
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui nama dan alamat email pengguna.
                </p>
            </div>


            <form
                action="{{ route('admin.users.update', $user) }}"
                method="POST"
                class="space-y-7 p-6"
            >

                @csrf
                @method('PUT')


                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Lengkap
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        maxlength="255"
                        autocomplete="name"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 @error('name') border-red-400 @enderror"
                    >

                    @error('name')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- EMAIL --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                        Alamat Email
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="contoh@email.com"
                        required
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 @error('email') border-red-400 @enderror"
                    >

                    @error('email')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        Pastikan alamat email aktif dan belum digunakan oleh akun lain.
                    </p>
                </div>


                {{-- PEMISAH PASSWORD --}}
                <div class="border-t border-slate-100 pt-6">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Keamanan Password
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Isi bagian ini hanya jika ingin mengganti password pengguna.
                                Jika dikosongkan, password saat ini tetap digunakan.
                            </p>
                        </div>

                    </div>

                </div>


                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        minlength="8"
                        placeholder="Masukkan password baru"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 @error('password') border-red-400 @enderror"
                    >

                    @error('password')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        Minimal 8 karakter.
                    </p>
                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                </div>


                {{-- INFORMASI ROLE --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6Zm10-10V7a4 4 0 0 0-8 0v4h8Z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-sm font-bold text-slate-800">
                                Hak Akses Pengguna
                            </p>

                            <div class="mt-2">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                                        Administrator
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                        Pengguna
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-xs leading-5 text-slate-500">
                                Pengubahan hak akses dilakukan melalui halaman Manajemen Data Pengguna.
                                Role tidak diubah melalui formulir ini.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- TOMBOL AKSI --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('admin.users.show', $user) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                        </svg>

                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </section>

    </div>

</x-admin-layout>
