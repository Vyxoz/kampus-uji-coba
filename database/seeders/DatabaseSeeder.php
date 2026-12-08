<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@kampusujicoba.ac.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Mahasiswa Biasa',
            'email' => 'user@kampusujicoba.ac.id',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);

        Mahasiswa::create([
            'nim' => '202601001',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'angkatan' => 2026,
        ]);
    }
}
