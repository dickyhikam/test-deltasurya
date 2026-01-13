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
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@medprescript.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);
        User::create([
            'name' => 'Dr. Strange',
            'email' => 'dokter@medprescript.com',
            'password' => Hash::make('password'),
            'role' => 'dokter',
        ]);
        User::create([
            'name' => 'Apoteker K-24',
            'email' => 'apoteker@medprescript.com',
            'password' => Hash::make('password'),
            'role' => 'apoteker',
        ]);
    }
}
