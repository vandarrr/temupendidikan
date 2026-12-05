<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $depok = City::where('name', 'Depok')->firstOrFail();

        $districts = [
            'Beji',
            'Bojongsari',
            'Cilodong',
            'Cimanggis',
            'Cinere',
            'Cipayung',
            'Limo',
            'Pancoran Mas',
            'Sawangan',
            'Sukmajaya',
            'Tapos',
        ];

        foreach ($districts as $district) {
            District::create([
                'city_id' => $depok->id,
                'name' => $district,
            ]);
        }
    }
}