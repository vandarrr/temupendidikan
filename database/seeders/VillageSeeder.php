<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            'Beji' => [
                'Beji',
                'Beji Timur',
                'Kemiri Muka',
                'Kukusan',
                'Pondok Cina',
                'Tanah Baru',
            ],

            'Bojongsari' => [
                'Bojongsari',
                'Bojongsari Baru',
                'Curug',
                'Duren Mekar',
                'Duren Seribu',
                'Pondok Petir',
                'Serua',
                'Ciputat',
            ],

            'Cilodong' => [
                'Cilodong',
                'Jatimulya',
                'Kalibaru',
                'Kalimulya',
                'Sukamaju',
            ],

            'Cimanggis' => [
                'Cisalak Pasar',
                'Curug',
                'Harjamukti',
                'Mekarsari',
                'Pasir Gunung Selatan',
                'Tugu',
            ],

            'Cinere' => [
                'Cinere',
                'Gandul',
                'Pangkalan Jati',
                'Pangkalan Jati Baru',
            ],

            'Cipayung' => [
                'Bojong Pondok Terong',
                'Cipayung',
                'Cipayung Jaya',
                'Pondok Jaya',
                'Ratujaya',
            ],

            'Limo' => [
                'Grogol',
                'Krukut',
                'Limo',
                'Meruyung',
            ],

            'Pancoran Mas' => [
                'Depok',
                'Depok Jaya',
                'Mampang',
                'Pancoran Mas',
                'Rangkapan Jaya',
                'Rangkapan Jaya Baru',
            ],

            'Sawangan' => [
                'Bedahan',
                'Cinangka',
                'Kedaung',
                'Pasir Putih',
                'Pengasinan',
                'Sawangan',
                'Sawangan Baru',
            ],

            'Sukmajaya' => [
                'Abadijaya',
                'Bakti Jaya',
                'Cisalak',
                'Mekarjaya',
                'Sukmajaya',
                'Tirtajaya',
            ],

            'Tapos' => [
                'Cilangkap',
                'Cimpaeun',
                'Jatijajar',
                'Leuwinanggung',
                'Sukatani',
                'Sukamaju Baru',
                'Tapos',
            ],

        ];


        foreach ($data as $districtName => $villages) {

            $district = District::where(
                'name',
                $districtName
            )->first();

            if (!$district) {
                continue;
            }


            foreach ($villages as $villageName) {

                Village::create([
                    'district_id' => $district->id,
                    'name' => $villageName,
                ]);

            }

        }
    }
}