<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Kampus',
            'email' => 'admin@test.com',
            'password' => bcrypt('123'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Pak Dosen',
            'email' => 'dosen@test.com',
            'password' => bcrypt('123'),
            'role' => 'dosen',
            'prodi' => 'Informatika',
        ]);
    }
}
