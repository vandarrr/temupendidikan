<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        SD - TemuPendidikan
    </title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family:
                Inter,
                Arial,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #f8faff 0%,
                    #f1f3ff 100%
                );

            color: #172033;

            min-height: 100vh;

        }


        /*
        |--------------------------------------------------------------------------
        | Navbar
        |--------------------------------------------------------------------------
        */

        .navbar {

            height: 72px;

            background: rgba(
                255,
                255,
                255,
                0.92
            );

            border-bottom:
                1px solid #edf0f5;

            display: flex;

            align-items: center;

        }


        .navbar-container {

            width: 90%;

            max-width: 1200px;

            margin: auto;

            display: flex;

            align-items: center;

            justify-content:
                space-between;

        }


        .logo {

            text-decoration: none;

            font-size: 22px;

            font-weight: 800;

            color: #5146e5;

        }


        .logo span {

            color: #172033;

        }


        .back-button {

            text-decoration: none;

            color: #697386;

            font-size: 13px;

            font-weight: 600;

            transition: 0.2s;

        }


        .back-button:hover {

            color: #5146e5;

        }


        /*
        |--------------------------------------------------------------------------
        | Hero
        |--------------------------------------------------------------------------
        */

        .hero {

            width: 90%;

            max-width: 1200px;

            margin: 50px auto 30px;

        }


        .badge {

            display: inline-block;

            padding:
                7px 12px;

            background: #e9e8ff;

            color: #5146e5;

            border-radius: 50px;

            font-size: 11px;

            font-weight: 700;

            margin-bottom: 15px;

        }


        .hero h1 {

            font-size: 38px;

            line-height: 1.2;

            margin-bottom: 12px;

        }


        .hero h1 span {

            color: #5146e5;

        }


        .hero p {

            max-width: 650px;

            color: #7d8799;

            font-size: 14px;

            line-height: 1.7;

        }


        /*
        |--------------------------------------------------------------------------
        | Search Box
        |--------------------------------------------------------------------------
        */

        .search-box {

            width: 90%;

            max-width: 1200px;

            margin: 0 auto 40px;

            background: white;

            border: 1px solid #edf0f5;

            border-radius: 22px;

            padding: 28px;

            box-shadow:
                0 15px 45px
                rgba(50, 60, 100, 0.07);

        }


        .search-title {

            font-size: 18px;

            font-weight: 700;

            margin-bottom: 5px;

        }


        .search-description {

            font-size: 12px;

            color: #8992a3;

            margin-bottom: 24px;

        }


        .filter-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 16px;

        }


        .form-group {

            display: flex;

            flex-direction: column;

            gap: 8px;

        }


        .form-group label {

            font-size: 12px;

            font-weight: 700;

            color: #3e4758;

        }


        .select-wrapper {

            position: relative;

        }


        .select {

            width: 100%;

            height: 48px;

            padding:
                0 40px 0 14px;

            border-radius: 11px;

            border:
                1px solid #e1e5ec;

            background: #fafbfe;

            color: #303949;

            outline: none;

            font-size: 13px;

            cursor: pointer;

            appearance: none;

            transition: 0.2s;

        }


        .select:focus {

            border-color: #5146e5;

            background: white;

            box-shadow:
                0 0 0 3px
                rgba(81, 70, 229, 0.08);

        }


        .select:disabled {

            background: #f1f3f7;

            color: #a0a7b4;

            cursor: not-allowed;

        }


        .select-arrow {

            position: absolute;

            right: 15px;

            top: 50%;

            transform:
                translateY(-50%);

            pointer-events: none;

            color: #8992a3;

            font-size: 12px;

        }


        /*
        |--------------------------------------------------------------------------
        | Button
        |--------------------------------------------------------------------------
        */

        .button-container {

            margin-top: 22px;

            display: flex;

            justify-content: flex-end;

        }


        .search-button {

            border: none;

            background:
                linear-gradient(
                    135deg,
                    #5146e5,
                    #7168f0
                );

            color: white;

            padding:
                13px 22px;

            border-radius: 11px;

            font-size: 12px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;

            box-shadow:
                0 8px 20px
                rgba(81, 70, 229, 0.2);

        }


        .search-button:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 12px 25px
                rgba(81, 70, 229, 0.27);

        }


        /*
        |--------------------------------------------------------------------------
        | Information
        |--------------------------------------------------------------------------
        */

        .info {

            width: 90%;

            max-width: 1200px;

            margin: 0 auto 60px;

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 18px;

        }


        .info-card {

            background: white;

            border:
                1px solid #edf0f5;

            border-radius: 17px;

            padding: 22px;

        }


        .info-icon {

            width: 42px;

            height: 42px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #eeedff;

            font-size: 19px;

            margin-bottom: 15px;

        }


        .info-card h3 {

            font-size: 14px;

            margin-bottom: 7px;

        }


        .info-card p {

            color: #8992a3;

            font-size: 11px;

            line-height: 1.6;

        }


        /*
        |--------------------------------------------------------------------------
        | Responsive
        |--------------------------------------------------------------------------
        */

        @media (max-width: 800px) {

            .filter-grid {

                grid-template-columns: 1fr;

            }


            .info {

                grid-template-columns:
                    1fr;

            }


            .hero h1 {

                font-size: 30px;

            }

        }


        @media (max-width: 500px) {

            .navbar-container {

                width: 86%;

            }


            .hero,
            .search-box,
            .info {

                width: 86%;

            }


            .search-box {

                padding: 20px;

            }


            .button-container {

                justify-content: stretch;

            }


            .search-button {

                width: 100%;

            }

        }

    </style>

</head>


<body>


    <!-- =========================================================
         NAVBAR
    ========================================================== -->

    <nav class="navbar">

        <div class="navbar-container">

            <a
                href="{{ route('dashboard') }}"
                class="logo"
            >

                Temu<span>Pendidikan</span>

            </a>


            <a
                href="{{ route('dashboard') }}"
                class="back-button"
            >

                ← Kembali ke Dashboard

            </a>

        </div>

    </nav>



    <!-- =========================================================
         HERO
    ========================================================== -->

    <section class="hero">

        <div class="badge">

            🎓 PENDIDIKAN DASAR

        </div>


        <h1>

            Temukan
            <span>Sekolah Dasar</span>
            Terbaik

        </h1>


        <p>

            Cari informasi Sekolah Dasar
            berdasarkan lokasi yang paling
            dekat dengan tempat tinggalmu.
            Pilih kota, kecamatan, dan kelurahan
            untuk mendapatkan hasil yang lebih
            sesuai.

        </p>

    </section>



    <!-- =========================================================
         SEARCH
    ========================================================== -->

    <section class="search-box">

        <div class="search-title">

            🔎 Cari Sekolah Dasar

        </div>


        <div class="search-description">

            Tentukan lokasi yang ingin kamu cari.

        </div>


        <div class="filter-grid">


            <!-- Kota -->

            <div class="form-group">

                <label for="city">

                    Kota / Kabupaten

                </label>


                <div class="select-wrapper">

                    <select
                        id="city"
                        class="select"
                    >

                        <option value="">

                            Memuat kota...

                        </option>

                    </select>


                    <span class="select-arrow">

                        ▼

                    </span>

                </div>

            </div>



            <!-- Kecamatan -->

            <div class="form-group">

                <label for="district">

                    Kecamatan

                </label>


                <div class="select-wrapper">

                    <select
                        id="district"
                        class="select"
                        disabled
                    >

                        <option value="">

                            Pilih Kecamatan

                        </option>

                    </select>


                    <span class="select-arrow">

                        ▼

                    </span>

                </div>

            </div>



            <!-- Kelurahan -->

            <div class="form-group">

                <label for="village">

                    Kelurahan

                </label>


                <div class="select-wrapper">

                    <select
                        id="village"
                        class="select"
                        disabled
                    >

                        <option value="">

                            Pilih Kelurahan

                        </option>

                    </select>


                    <span class="select-arrow">

                        ▼

                    </span>

                </div>

            </div>

        </div>



        <!-- Button -->

        <div class="button-container">

            <button
                type="button"
                id="searchSchool"
                class="search-button"
            >

                🔎 Tampilkan Sekolah

            </button>

        </div>

    </section>



    <!-- =========================================================
         INFORMATION
    ========================================================== -->

    <section class="info">


        <div class="info-card">

            <div class="info-icon">

                📍

            </div>


            <h3>

                Berdasarkan Lokasi

            </h3>


            <p>

                Temukan sekolah berdasarkan
                kota, kecamatan, hingga
                kelurahan tempat tinggal.

            </p>

        </div>



        <div class="info-card">

            <div class="info-icon">

                🏫

            </div>


            <h3>

                Informasi Sekolah

            </h3>


            <p>

                Lihat informasi sekolah
                secara lebih lengkap dalam
                satu platform.

            </p>

        </div>



        <div class="info-card">

            <div class="info-icon">

                ⚡

            </div>


            <h3>

                Lebih Cepat

            </h3>


            <p>

                Tidak perlu mencari satu per
                satu melalui Google. Temukan
                sekolah dengan beberapa klik.

            </p>

        </div>


    </section>



    <!-- =========================================================
         JAVASCRIPT
    ========================================================== -->

    <script>

        /*
        |--------------------------------------------------------------------------
        | Elements
        |--------------------------------------------------------------------------
        */

        const citySelect =
            document.getElementById('city');

        const districtSelect =
            document.getElementById('district');

        const villageSelect =
            document.getElementById('village');

        const searchSchool =
            document.getElementById('searchSchool');



        /*
        |--------------------------------------------------------------------------
        | Reset Select
        |--------------------------------------------------------------------------
        */

        function resetSelect(
            select,
            placeholder
        ) {

            select.innerHTML = `
                <option value="">
                    ${placeholder}
                </option>
            `;

            select.disabled = true;

        }



        /*
        |--------------------------------------------------------------------------
        | Add Options
        |--------------------------------------------------------------------------
        */

        function addOptions(
            select,
            data
        ) {

            data.forEach(item => {

                const option =
                    document.createElement(
                        'option'
                    );

                option.value =
                    item.id;

                option.textContent =
                    item.name;

                select.appendChild(
                    option
                );

            });

        }



        /*
        |--------------------------------------------------------------------------
        | Load Cities
        |--------------------------------------------------------------------------
        */

        async function loadCities()
        {

            try {

                const response =
                    await fetch(
                        "{{ route('locations.cities') }}"
                    );


                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data kota.'
                    );

                }


                const cities =
                    await response.json();


                citySelect.innerHTML = `
                    <option value="">
                        Pilih Kota / Kabupaten
                    </option>
                `;


                addOptions(
                    citySelect,
                    cities
                );


            } catch (error) {

                console.error(
                    error
                );


                citySelect.innerHTML = `
                    <option value="">
                        Gagal memuat kota
                    </option>
                `;

            }

        }



        /*
        |--------------------------------------------------------------------------
        | City Change
        |--------------------------------------------------------------------------
        */

        citySelect.addEventListener(
            'change',
            async function ()
            {

                const cityId =
                    this.value;


                resetSelect(
                    districtSelect,
                    'Pilih Kecamatan'
                );


                resetSelect(
                    villageSelect,
                    'Pilih Kelurahan'
                );


                if (!cityId) {

                    return;

                }


                try {

                    const response =
                        await fetch(
                            `/locations/cities/${cityId}/districts`
                        );


                    if (!response.ok) {

                        throw new Error(
                            'Gagal mengambil kecamatan.'
                        );

                    }


                    const districts =
                        await response.json();


                    addOptions(
                        districtSelect,
                        districts
                    );


                    districtSelect.disabled =
                        false;


                } catch (error) {

                    console.error(
                        error
                    );

                }

            }
        );



        /*
        |--------------------------------------------------------------------------
        | District Change
        |--------------------------------------------------------------------------
        */

        districtSelect.addEventListener(
            'change',
            async function ()
            {

                const districtId =
                    this.value;


                resetSelect(
                    villageSelect,
                    'Pilih Kelurahan'
                );


                if (!districtId) {

                    return;

                }


                try {

                    const response =
                        await fetch(
                            `/locations/districts/${districtId}/villages`
                        );


                    if (!response.ok) {

                        throw new Error(
                            'Gagal mengambil kelurahan.'
                        );

                    }


                    const villages =
                        await response.json();


                    addOptions(
                        villageSelect,
                        villages
                    );


                    villageSelect.disabled =
                        false;


                } catch (error) {

                    console.error(
                        error
                    );

                }

            }
        );



        /*
        |--------------------------------------------------------------------------
        | Search School
        |--------------------------------------------------------------------------
        */

        searchSchool.addEventListener(
            'click',
            function ()
            {

                const cityId =
                    citySelect.value;

                const districtId =
                    districtSelect.value;

                const villageId =
                    villageSelect.value;


                /*
                |--------------------------------------------------------------------------
                | Kota wajib dipilih
                |--------------------------------------------------------------------------
                */

                if (!cityId) {

                    alert(
                        'Silakan pilih kota terlebih dahulu.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Create Query
                |--------------------------------------------------------------------------
                */

                const params =
                    new URLSearchParams();


                params.set(
                    'level',
                    'SD'
                );


                params.set(
                    'city_id',
                    cityId
                );


                if (districtId) {

                    params.set(
                        'district_id',
                        districtId
                    );

                }


                if (villageId) {

                    params.set(
                        'village_id',
                        villageId
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Redirect
                |--------------------------------------------------------------------------
                */

                window.location.href =
                    "{{ route('pendidikan.schools') }}"
                    + '?'
                    + params.toString();

            }
        );



        /*
        |--------------------------------------------------------------------------
        | Load Data
        |--------------------------------------------------------------------------
        */

        loadCities();

    </script>


</body>

</html>