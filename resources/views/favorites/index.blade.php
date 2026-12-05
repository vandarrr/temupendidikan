<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Favorit - TemuPendidikan</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                #f5f7fb;

            color:
                #1f2937;
        }


        /* =========================
           NAVBAR
        ========================== */

        .navbar {
            background:
                #ffffff;

            border-bottom:
                1px solid #e5e7eb;

            position:
                sticky;

            top: 0;

            z-index: 1000;
        }


        .navbar-container {
            max-width:
                1180px;

            margin:
                0 auto;

            padding:
                16px 24px;

            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;
        }


        .brand {
            text-decoration:
                none;

            color:
                #2563eb;

            font-size:
                22px;

            font-weight:
                800;
        }


        .brand span {
            color:
                #111827;
        }


        .back-button {
            text-decoration:
                none;

            display:
                inline-flex;

            align-items:
                center;

            gap:
                7px;

            padding:
                9px 15px;

            background:
                #f3f4f6;

            color:
                #374151;

            border-radius:
                10px;

            font-size:
                14px;

            font-weight:
                600;

            transition:
                0.2s;
        }


        .back-button:hover {
            background:
                #e5e7eb;

            transform:
                translateX(-2px);
        }


        /* =========================
           CONTAINER
        ========================== */

        .container {
            max-width:
                1180px;

            margin:
                0 auto;

            padding:
                40px 24px 60px;
        }


        /* =========================
           HEADER
        ========================== */

        .page-header {
            margin-bottom:
                30px;
        }


        .page-header-top {
            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;

            gap:
                20px;
        }


        .page-title {
            font-size:
                30px;

            color:
                #111827;

            margin-bottom:
                7px;
        }


        .page-description {
            color:
                #64748b;

            font-size:
                15px;
        }


        .favorite-count {
            padding:
                9px 14px;

            border-radius:
                999px;

            background:
                #fff1f2;

            color:
                #e11d48;

            font-size:
                14px;

            font-weight:
                700;

            white-space:
                nowrap;
        }


        /* =========================
           SUCCESS MESSAGE
        ========================== */

        .success-message {
            margin-bottom:
                25px;

            padding:
                14px 18px;

            border-radius:
                12px;

            background:
                #ecfdf5;

            border:
                1px solid #a7f3d0;

            color:
                #047857;

            font-size:
                14px;

            font-weight:
                600;
        }


        /* =========================
           FAVORITE GRID
        ========================== */

        .favorite-grid {
            display:
                grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap:
                22px;
        }


        /* =========================
           SCHOOL CARD
        ========================== */

        .school-card {
            background:
                #ffffff;

            border:
                1px solid #e5e7eb;

            border-radius:
                18px;

            overflow:
                hidden;

            box-shadow:
                0 8px 25px
                rgba(15, 23, 42, 0.06);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }


        .school-card:hover {
            transform:
                translateY(-4px);

            box-shadow:
                0 14px 35px
                rgba(15, 23, 42, 0.10);
        }


        /* =========================
           SCHOOL PHOTO
        ========================== */

        .school-image-wrapper {
            position:
                relative;

            width:
                100%;

            height:
                210px;

            background:
                linear-gradient(
                    135deg,
                    #dbeafe,
                    #eff6ff
                );
        }


        .school-image {
            width:
                100%;

            height:
                100%;

            object-fit:
                cover;

            display:
                block;
        }


        .school-placeholder {
            width:
                100%;

            height:
                100%;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            flex-direction:
                column;

            color:
                #64748b;
        }


        .school-placeholder-icon {
            font-size:
                55px;

            margin-bottom:
                5px;
        }


        /* =========================
           FAVORITE BUTTON
        ========================== */

        .favorite-form {
            position:
                absolute;

            top:
                12px;

            right:
                12px;

            z-index:
                10;
        }


        .favorite-button {
            width:
                40px;

            height:
                40px;

            border:
                none;

            border-radius:
                50%;

            background:
                rgba(255, 255, 255, 0.96);

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            font-size:
                20px;

            cursor:
                pointer;

            box-shadow:
                0 5px 15px
                rgba(0, 0, 0, 0.10);

            transition:
                0.2s;
        }


        .favorite-button:hover {
            transform:
                scale(1.08);

            background:
                #ffffff;
        }


        /* =========================
           SCHOOL CONTENT
        ========================== */

        .school-content {
            padding:
                20px;
        }


        .school-level {
            display:
                inline-flex;

            padding:
                6px 10px;

            border-radius:
                999px;

            background:
                #eff6ff;

            color:
                #2563eb;

            font-size:
                12px;

            font-weight:
                700;

            margin-bottom:
                10px;
        }


        .school-name {
            color:
                #111827;

            font-size:
                19px;

            line-height:
                1.35;

            margin-bottom:
                10px;
        }


        .school-status {
            font-size:
                13px;

            font-weight:
                700;

            margin-bottom:
                12px;
        }


        .status-negeri {
            color:
                #16a34a;
        }


        .status-swasta {
            color:
                #7c3aed;
        }


        .school-location {
            display:
                flex;

            align-items:
                flex-start;

            gap:
                7px;

            color:
                #64748b;

            font-size:
                13px;

            line-height:
                1.5;

            min-height:
                40px;

            margin-bottom:
                15px;
        }


        .school-location-icon {
            flex-shrink:
                0;
        }


        /* =========================
           CARD FOOTER
        ========================== */

        .school-footer {
            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;

            gap:
                12px;

            padding-top:
                15px;

            border-top:
                1px solid #f1f5f9;
        }


        .accreditation {
            display:
                inline-flex;

            align-items:
                center;

            justify-content:
                center;

            min-width:
                34px;

            height:
                30px;

            padding:
                0 9px;

            border-radius:
                8px;

            background:
                #fef3c7;

            color:
                #92400e;

            font-size:
                13px;

            font-weight:
                800;
        }


        .detail-button {
            display:
                inline-flex;

            align-items:
                center;

            gap:
                5px;

            padding:
                9px 13px;

            border-radius:
                9px;

            background:
                #2563eb;

            color:
                #ffffff;

            text-decoration:
                none;

            font-size:
                13px;

            font-weight:
                700;

            transition:
                0.2s;
        }


        .detail-button:hover {
            background:
                #1d4ed8;

            transform:
                translateX(2px);
        }


        /* =========================
           EMPTY STATE
        ========================== */

        .empty-state {
            background:
                #ffffff;

            border:
                1px solid #e5e7eb;

            border-radius:
                20px;

            padding:
                70px 25px;

            text-align:
                center;

            box-shadow:
                0 8px 25px
                rgba(15, 23, 42, 0.05);
        }


        .empty-icon {
            width:
                75px;

            height:
                75px;

            margin:
                0 auto 18px;

            border-radius:
                50%;

            background:
                #fff1f2;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            font-size:
                35px;
        }


        .empty-title {
            font-size:
                22px;

            color:
                #111827;

            margin-bottom:
                8px;
        }


        .empty-description {
            max-width:
                500px;

            margin:
                0 auto 22px;

            color:
                #64748b;

            font-size:
                14px;

            line-height:
                1.7;
        }


        .search-button {
            display:
                inline-flex;

            align-items:
                center;

            gap:
                7px;

            padding:
                11px 18px;

            border-radius:
                10px;

            background:
                #2563eb;

            color:
                #ffffff;

            text-decoration:
                none;

            font-size:
                14px;

            font-weight:
                700;

            transition:
                0.2s;
        }


        .search-button:hover {
            background:
                #1d4ed8;

            transform:
                translateY(-2px);
        }


        /* =========================
           FOOTER
        ========================== */

        .footer {
            text-align:
                center;

            padding:
                30px 20px;

            color:
                #94a3b8;

            font-size:
                13px;
        }


        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 950px) {

            .favorite-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 650px) {

            .navbar-container {
                padding:
                    14px 16px;
            }


            .brand {
                font-size:
                    19px;
            }


            .container {
                padding:
                    28px 15px 45px;
            }


            .page-header-top {
                align-items:
                    flex-start;

                flex-direction:
                    column;
            }


            .page-title {
                font-size:
                    25px;
            }


            .favorite-grid {
                grid-template-columns:
                    1fr;
            }


            .school-image-wrapper {
                height:
                    220px;
            }

        }

    </style>

</head>


<body>


    {{-- =========================
         NAVBAR
    ========================== --}}

    <nav class="navbar">

        <div class="navbar-container">

            <a
                href="{{ route('dashboard') }}"
                class="brand"
            >

                Temu<span>Pendidikan</span>

            </a>


            <a
                href="{{ route('dashboard') }}"
                class="back-button"
            >

                ← Dashboard

            </a>

        </div>

    </nav>



    {{-- =========================
         MAIN
    ========================== --}}

    <main class="container">


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="success-message">

                {{ session('success') }}

            </div>

        @endif



        {{-- =========================
             PAGE HEADER
        ========================== --}}

        <div class="page-header">

            <div class="page-header-top">

                <div>

                    <h1 class="page-title">

                        ❤️ Sekolah Favorit

                    </h1>


                    <p class="page-description">

                        Daftar sekolah yang kamu simpan
                        sebagai favorit.

                    </p>

                </div>


                <div class="favorite-count">

                    {{ $favorites->count() }}

                    {{
                        $favorites->count() == 1
                        ? 'Sekolah'
                        : 'Sekolah'
                    }}

                </div>

            </div>

        </div>



        {{-- =========================
             FAVORIT ADA
        ========================== --}}

        @if($favorites->count() > 0)

            <div class="favorite-grid">


                @foreach($favorites as $favorite)

                    @php

                        $school = $favorite->school;

                    @endphp


                    @if($school)

                        <article class="school-card">


                            {{-- =========================
                                 PHOTO
                            ========================== --}}

                            <div class="school-image-wrapper">


                                @if(
                                    $school->photo &&
                                    file_exists(
                                        public_path(
                                            'images/' . $school->photo
                                        )
                                    )
                                )

                                    <img
                                        src="{{ asset(
                                            'images/' . $school->photo
                                        ) }}"
                                        alt="{{ $school->name }}"
                                        class="school-image"
                                    >

                                @else

                                    <div class="school-placeholder">

                                        <div class="school-placeholder-icon">
                                            🏫
                                        </div>

                                        <span>
                                            Foto belum tersedia
                                        </span>

                                    </div>

                                @endif



                                {{-- =========================
                                     HAPUS FAVORIT
                                ========================== --}}

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'favorites.destroy',
                                        $school
                                    ) }}"
                                    class="favorite-form"
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="favorite-button"
                                        title="Hapus dari favorit"
                                        onclick="
                                            return confirm(
                                                'Hapus sekolah ini dari favorit?'
                                            );
                                        "
                                    >

                                        ❤️

                                    </button>

                                </form>


                            </div>



                            {{-- =========================
                                 CONTENT
                            ========================== --}}

                            <div class="school-content">


                                <div class="school-level">

                                    {{ $school->level }}

                                </div>


                                <h2 class="school-name">

                                    {{ $school->name }}

                                </h2>


                                <div
                                    class="
                                        school-status
                                        {{
                                            strtolower(
                                                $school->status ?? ''
                                            ) === 'negeri'
                                                ? 'status-negeri'
                                                : 'status-swasta'
                                        }}
                                    "
                                >

                                    {{ $school->status ?? '-' }}

                                </div>


                                <div class="school-location">

                                    <span
                                        class="school-location-icon"
                                    >
                                        📍
                                    </span>


                                    <span>

                                        @if($school->district)

                                            {{ $school->district->name }},

                                        @endif


                                        @if($school->city)

                                            {{ $school->city->name }}

                                        @endif


                                        @if(
                                            !$school->district &&
                                            !$school->city
                                        )

                                            Lokasi belum tersedia

                                        @endif

                                    </span>

                                </div>



                                {{-- =========================
                                     FOOTER CARD
                                ========================== --}}

                                <div class="school-footer">


                                    <div>

                                        <small
                                            style="
                                                display:block;
                                                color:#94a3b8;
                                                font-size:11px;
                                                margin-bottom:3px;
                                            "
                                        >

                                            Akreditasi

                                        </small>


                                        <span class="accreditation">

                                            {{
                                                $school->accreditation
                                                ?? '-'
                                            }}

                                        </span>

                                    </div>


                                    <a
                                        href="{{ route(
                                            'pendidikan.school.detail',
                                            $school
                                        ) }}"
                                        class="detail-button"
                                    >

                                        Lihat Detail →

                                    </a>

                                </div>


                            </div>

                        </article>

                    @endif

                @endforeach


            </div>


        {{-- =========================
             BELUM ADA FAVORIT
        ========================== --}}

        @else

            <div class="empty-state">

                <div class="empty-icon">

                    ❤️

                </div>


                <h2 class="empty-title">

                    Belum Ada Sekolah Favorit

                </h2>


                <p class="empty-description">

                    Kamu belum menyimpan sekolah apa pun.
                    Cari sekolah yang kamu minati dan tekan
                    tombol ♡ untuk menambahkannya ke daftar favorit.

                </p>


                <a
                    href="{{ route('dashboard') }}"
                    class="search-button"
                >

                    🔎 Cari Sekolah

                </a>

            </div>

        @endif


    </main>



    {{-- =========================
         FOOTER
    ========================== --}}

    <footer class="footer">

        © {{ date('Y') }}

        TemuPendidikan.

        Semua hak dilindungi.

    </footer>


</body>

</html>
