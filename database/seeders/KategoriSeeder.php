<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create(['ket_kategori' => 'Sarana Lapangan']);
        Kategori::create(['ket_kategori' => 'Sarana Toilet']);
        Kategori::create(['ket_kategori' => 'Sarana Kelas']);
        Kategori::create(['ket_kategori' => 'Sarana perpustakaan']);
        Kategori::create(['ket_kategori' => 'Sarana labor RPL']);

    }
}
