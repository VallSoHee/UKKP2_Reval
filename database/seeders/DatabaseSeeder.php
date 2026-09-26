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
        // User::factory(10)->create();

        // Akun default untuk tiap role, agar bisa langsung login setelah migrate:fresh --seed.
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->petugas()->create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
        ]);

        User::factory()->customer()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
