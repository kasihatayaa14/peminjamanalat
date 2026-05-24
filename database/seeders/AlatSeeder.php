<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alat')->insert([
            [
                'nama_alat' => 'Laptop',
                'kategori_id' => 1,
                'stok' => 10
            ],
            [
                'nama_alat' => 'Printer',
                'kategori_id' => 2,
                'stok' => 5
            ],
            [
                'nama_alat' => 'Proyektor',
                'kategori_id' => 1,
                'stok' => 3
            ],
        ]);
    }
}