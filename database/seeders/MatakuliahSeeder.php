<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Matakuliah::create(['kode_mk' => 'MK01', 'nama_mk' => 'Pemrograman Web', 'sks' => 3, 'semester' => '4']);
        \App\Models\Matakuliah::create(['kode_mk' => 'MK02', 'nama_mk' => 'Basis Data', 'sks' => 3, 'semester' => '4']);
        \App\Models\Matakuliah::create(['kode_mk' => 'MK03', 'nama_mk' => 'AI Automation', 'sks' => 3, 'semester' => '4']);
        \App\Models\Matakuliah::create(['kode_mk' => 'MK04', 'nama_mk' => 'Business Digital', 'sks' => 3, 'semester' => '4']);
        
    }
}
