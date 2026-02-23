<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    // Run the database seeds
    
    public function run() {
    User::create([
    'name'=>'Admin',
    'username'=>'admin',
    'password'=>bcrypt('admin123'),
    'role'=>'admin'
    ]);

    User::create([
    'name'=>'Citra',
    'username'=>'3697',
    'password'=>bcrypt('3697'),
    'role'=>'siswa',
    'nis'=>'3697'
    ]);
}

}
