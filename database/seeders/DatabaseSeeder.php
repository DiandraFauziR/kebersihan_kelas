<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Kelas::create([
            'nama_kelas' => 'XII RPL 1',
            'wali_kelas' => 'Bpk. Budi'
        ]);

        \App\Models\Kelas::create([
            'nama_kelas' => 'XII RPL 2',
            'wali_kelas' => 'Ibu Siti'
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kebersihan Lantai',
            'bobot' => 25
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kebersihan Papan Tulis',
            'bobot' => 20
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kerapihan Meja & Kursi',
            'bobot' => 20
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kebersihan Kaca',
            'bobot' => 20
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Tempat Sampah',
            'bobot' => 15
        ]);
    }

}
