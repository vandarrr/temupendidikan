<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\schools\TkSeeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            schools\TkSeeder::class,
            schools\SdSeeder::class,
            schools\SmpSeeder::class,
            schools\SmaSeeder::class,
            schools\SmkSeeder::class,
            schools\UniversitasSeeder::class,
        ]);
    }
}