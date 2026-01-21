<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Rappi',
            'email' => 'mukhammadraffi5@gmail.com',
            'jabatan' => 'admin',
            'password' => Hash::make('Rappizr7'),
            'is_tugas' => false,
        ]);

        User::create([
            'nama' => 'Rappizr',
            'email' => 'rappizr@gmail.com',
            'jabatan' => 'user',
            'password' => Hash::make('Rappizr7'),
            'is_tugas' => false,
        ]);

         User::create([
            'nama' => 'Rappizr1',
            'email' => 'rappizr1@gmail.com',
            'jabatan' => 'user',
            'password' => Hash::make('Rappizr7'),
            'is_tugas' => false,
        ]);
    }
}
