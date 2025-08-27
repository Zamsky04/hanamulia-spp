<?php

namespace Database\Seeders;

use App\Models\Kontak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KontakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kontak::create([
            'nama_sekolah' => 'SDTQ Hana Mulia',
            'alamat' => 'Jl. Pendidikan No. 123, Kota Mulia',
            'telepon' => '081234567890',
            'email' => 'info@hanamulia.sch.id',
            'pesan' => 'Selamat datang di SDTQ Hana Mulia!',
        ]);
    }
}
