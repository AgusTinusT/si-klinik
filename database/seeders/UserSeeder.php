<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run()
    {
        // User untuk Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@klinik.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User untuk Dokter
        User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'dokter@klinik.com',
            'password' => Hash::make('password'),
            'role' => 'dokter',
        ]);

        // User untuk Petugas Pendaftaran
        User::create([
            'name' => 'Petugas Pendaftaran',
            'email' => 'pendaftaran@klinik.com',
            'password' => Hash::make('password'),
            'role' => 'pendaftaran',
        ]);

        // User untuk Kasir
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@klinik.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);
    }
}
