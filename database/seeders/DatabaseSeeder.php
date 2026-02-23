<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        if(!User::where('username', 'admin')->exists()){
            User::create([
                'name' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'nis' => null
            ]);
        }

        // Siswa
        if(!User::where('username', '3697')->exists()){
            User::create([
                'name' => 'Citra',
                'username' => '3697',
                'password' => bcrypt('3697'),
                'role' => 'siswa',
                'nis' => '3697'
            ]);
        }

        // Kategori contoh
        if(!Kategori::count()){
            Kategori::insert([
                ['ket_kategori' => 'Sarana Lapangan'],
                ['ket_kategori' => 'Sarana Toilet'],
                ['ket_kategori' => 'Sarana Kelas'],
                ['ket_kategori' => 'Sarana Lainnya'],
            ]);
        }
    }
}
