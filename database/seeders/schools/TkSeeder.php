<?php

namespace Database\Seeders\schools;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\City;
use App\Models\District;
use App\Models\Village;

class TkSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | KOTA DEPOK
        |--------------------------------------------------------------------------
        */

        $depok = City::where('name', 'Depok')->first();

        if (!$depok) {
            $this->command->error('Kota Depok tidak ditemukan.');
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | DATA TK
        |--------------------------------------------------------------------------
        |
        | Format:
        |
        | 'name'         = Nama sekolah
        | 'status'       = NEGERI / SWASTA
        | 'district'     = Nama kecamatan
        | 'village'      = Nama kelurahan
        | 'photo'        = Nama/path foto atau null
        | 'address'      = Alamat sekolah
        | 'google_maps'  = Link Google Maps atau null
        | 'website'      = Website sekolah atau null
        | 'description'  = Deskripsi atau null
        | 'accreditation'= Akreditasi atau null
        | 'latitude'     = Latitude atau null
        | 'longitude'    = Longitude atau null
        |
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | 1. KECAMATAN BEJI
        |--------------------------------------------------------------------------
        */

        $beji = District::where('city_id', $depok->id)
            ->where('name', 'Beji')
            ->first();

        if ($beji) {

            /*
            |------------------------------------------------------------------
            | TK DI BEJI
            |------------------------------------------------------------------
            */

            // CONTOH DATA
            // Hapus atau ganti dengan data TK sebenarnya.

            $village = Village::where('district_id', $beji->id)
                ->where('name', 'Beji')
                ->first();

            if ($village) {

                School::create([
    'name' => 'TK Aisyiyah',
    'level' => 'TK',
    'status' => 'SWASTA',

    'city_id' => $depok->id,
    'district_id' => $beji->id,
    'village_id' => $village->id,

    'photo' => 'schools/TK-Aisyiyah.jpg',

    'address' => 'Jl. Contoh No. 10, Beji, Kota Depok',

    'google_maps' => 'https://maps.google.com/',

    'website' => null,

    'description' =>
        'Informasi lengkap mengenai TK Aisyiyah.',

    'accreditation' => 'A',

    'latitude' => null,
    'longitude' => null,
]);;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 2. KECAMATAN BOJONGSARI
        |--------------------------------------------------------------------------
        */

        $bojongsari = District::where('city_id', $depok->id)
            ->where('name', 'Bojongsari')
            ->first();

        if ($bojongsari) {

            /*
            |------------------------------------------------------------------
            | TAMBAHKAN DATA TK BOJONGSARI DI SINI
            |------------------------------------------------------------------
            */

            // Contoh:
            //
            // $village = Village::where('district_id', $bojongsari->id)
            //     ->where('name', 'Bojongsari')
            //     ->first();
            //
            // if ($village) {
            //
            //     School::create([
            //         'name' => 'Nama TK',
            //         'level' => 'TK',
            //         'status' => 'SWASTA',
            //         'city_id' => $depok->id,
            //         'district_id' => $bojongsari->id,
            //         'village_id' => $village->id,
            //         'photo' => null,
            //         'address' => 'Alamat lengkap TK',
            //         'google_maps' => null,
            //         'website' => null,
            //         'description' => null,
            //         'accreditation' => null,
            //         'latitude' => null,
            //         'longitude' => null,
            //     ]);
            //
            // }

        }


        /*
        |--------------------------------------------------------------------------
        | 3. KECAMATAN CILODONG
        |--------------------------------------------------------------------------
        */

        $cilodong = District::where('city_id', $depok->id)
            ->where('name', 'Cilodong')
            ->first();

        if ($cilodong) {

            // Tambahkan data TK Cilodong di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 4. KECAMATAN CIMANGGIS
        |--------------------------------------------------------------------------
        */

        $cimanggis = District::where('city_id', $depok->id)
            ->where('name', 'Cimanggis')
            ->first();

        if ($cimanggis) {

            // Tambahkan data TK Cimanggis di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 5. KECAMATAN CINERE
        |--------------------------------------------------------------------------
        */

        $cinere = District::where('city_id', $depok->id)
            ->where('name', 'Cinere')
            ->first();

        if ($cinere) {

            // Tambahkan data TK Cinere di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 6. KECAMATAN CIPAYUNG
        |--------------------------------------------------------------------------
        */

        $cipayung = District::where('city_id', $depok->id)
            ->where('name', 'Cipayung')
            ->first();

        if ($cipayung) {

            // Tambahkan data TK Cipayung di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 7. KECAMATAN LIMO
        |--------------------------------------------------------------------------
        */

        $limo = District::where('city_id', $depok->id)
            ->where('name', 'Limo')
            ->first();

        if ($limo) {

            // Tambahkan data TK Limo di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 8. KECAMATAN PANCORAN MAS
        |--------------------------------------------------------------------------
        */

        $pancoranMas = District::where('city_id', $depok->id)
            ->where('name', 'Pancoran Mas')
            ->first();

        if ($pancoranMas) {

            // Tambahkan data TK Pancoran Mas di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 9. KECAMATAN SAWANGAN
        |--------------------------------------------------------------------------
        */

        $sawangan = District::where('city_id', $depok->id)
            ->where('name', 'Sawangan')
            ->first();

        if ($sawangan) {

            // Tambahkan data TK Sawangan di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 10. KECAMATAN SUKMAJAYA
        |--------------------------------------------------------------------------
        */

        $sukmajaya = District::where('city_id', $depok->id)
            ->where('name', 'Sukmajaya')
            ->first();

        if ($sukmajaya) {

            // Tambahkan data TK Sukmajaya di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | 11. KECAMATAN TAPOS
        |--------------------------------------------------------------------------
        */

        $tapos = District::where('city_id', $depok->id)
            ->where('name', 'Tapos')
            ->first();

        if ($tapos) {

            // Tambahkan data TK Tapos di sini.

        }


        /*
        |--------------------------------------------------------------------------
        | SELESAI
        |--------------------------------------------------------------------------
        */

        $this->command->info(
            'Seeder data TK berhasil dijalankan.'
        );
    }
}