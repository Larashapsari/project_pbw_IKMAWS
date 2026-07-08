<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Akun Owner default — silakan login lalu ganti passwordnya,
        // atau buat akun owner baru manual lewat tinker/DB.
        Owner::firstOrCreate(
            ['email' => 'owner@arthawangsa.com'],
            [
                'nama_owner' => 'Owner Artha Wangsa Sentosa',
                'password' => Hash::make('owner12345'),
            ]
        );
    }
}
