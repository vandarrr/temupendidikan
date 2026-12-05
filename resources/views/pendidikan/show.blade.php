<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail {{ $levelName }} | TemuPendidikan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-slate-50 text-slate-800">


    <!-- NAVBAR -->

    <nav class="border-b border-slate-200 bg-white">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-xl text-white">
                    🎓
                </div>

                <span class="text-lg font-bold">

                    Temu<span class="text-blue-600">
                        Pendidikan
                    </span>

                </span>

            </a>


            <a
                href="{{ route('pendidikan.index', $level) }}"
                class="text-sm font-semibold text-slate-600 hover:text-blue-600">

                ← Kembali

            </a>

        </div>

    </nav>



    <!-- DETAIL -->

    <main class="mx-auto max-w-7xl px-6 py-10">


        <!-- Image -->

        <div class="flex h-72 items-center justify-center rounded-3xl bg-slate-200 text-8xl shadow-sm">

            🏫

        </div>



        <!-- Content -->

        <div class="mt-8 grid gap-8 lg:grid-cols-3">


            <!-- Main -->

            <div class="lg:col-span-2">


                <div class="flex flex-wrap items-center gap-3">

                    <span class="rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600">

                        {{ strtoupper($level) }}

                    </span>


                    <span class="rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-600">

                        Akreditasi A

                    </span>

                </div>


                <h1 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl">

                    Contoh {{ $levelName }}

                </h1>


                <p class="mt-4 text-slate-500">

                    📍 Beji, Kota Depok, Jawa Barat

                </p>



                <!-- Tentang -->

                <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="text-xl font-bold text-slate-900">
                        Tentang Pendidikan
                    </h2>

                    <p class="mt-4 leading-7 text-slate-600">

                        Halaman ini nantinya akan berisi informasi lengkap
                        mengenai sekolah atau perguruan tinggi.
                        Data akan diambil dari database TemuPendidikan.

                    </p>

                </div>



                <!-- Fasilitas -->

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="text-xl font-bold text-slate-900">
                        Fasilitas
                    </h2>


                    <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3">


                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            🏫
                            <p class="mt-2 text-sm font-medium">
                                Ruang Kelas
                            </p>
                        </div>


                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            📚
                            <p class="mt-2 text-sm font-medium">
                                Perpustakaan
                            </p>
                        </div>


                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            💻
                            <p class="mt-2 text-sm font-medium">
                                Laboratorium
                            </p>
                        </div>


                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            ⚽
                            <p class="mt-2 text-sm font-medium">
                                Lapangan
                            </p>
                        </div>


                    </div>

                </div>

            </div>



            <!-- Sidebar -->

            <aside>


                <div class="sticky top-8 rounded-2xl border border-slate-200 bg-white p-6">


                    <h2 class="text-lg font-bold text-slate-900">
                        Informasi
                    </h2>


                    <div class="mt-6 space-y-5">


                        <div>

                            <p class="text-xs font-medium uppercase text-slate-400">
                                Jenjang
                            </p>

                            <p class="mt-1 font-semibold">
                                {{ $levelName }}
                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-medium uppercase text-slate-400">
                                Lokasi
                            </p>

                            <p class="mt-1 font-semibold">
                                Beji, Depok
                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-medium uppercase text-slate-400">
                                Akreditasi
                            </p>

                            <p class="mt-1 font-semibold text-emerald-600">
                                A
                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-medium uppercase text-slate-400">
                                Telepon
                            </p>

                            <p class="mt-1 font-semibold">
                                021-XXXXXXX
                            </p>

                        </div>

                    </div>


                    <button
                        class="mt-7 w-full rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">

                        📍 Lihat Lokasi

                    </button>

                </div>

            </aside>

        </div>

    </main>


</body>

</html>