<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => '123456',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas',
            'username' => 'petugas',
            'password' => '123456',
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Peminjam',
            'username' => 'peminjam',
            'password' => '123456',
            'role' => 'peminjam'
        ]);
    }
}