<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@temupendidikan.com',
        ]);

        $admin->name = 'Administrator TemuPendidikan';
        $admin->password = 'admin12345';
        $admin->role = 'admin';

        $admin->save();

        $this->command->info(
            'Akun admin berhasil dibuat atau diperbarui.'
        );
    }
}
