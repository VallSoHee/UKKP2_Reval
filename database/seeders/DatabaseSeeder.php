<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Menggunakan updateOrCreate berdasarkan email supaya seeder ini aman
     * dijalankan berulang kali (idempotent) tanpa error duplicate entry.
     */
    public function run(): void
    {
        // Akun admin default
        User::query()->updateOrCreate(
            ['email' => 'admin@serkom.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Akun user default
        User::query()->updateOrCreate(
            ['email' => 'user@serkom.test'],
            [
                'name' => 'User Test',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Akun petugas default
        User::query()->updateOrCreate(
            ['email' => 'petugas@serkom.test'],
            [
                'name' => 'Petugas Test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]
        );
    }
}