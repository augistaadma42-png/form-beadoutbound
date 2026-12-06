<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            'Surabaya',
            'Tulungagung',
            'Kediri',
            'Trenggalek',
            'Nganjuk',
        ];

        foreach ($lokasi as $nama) {
            Lokasi::firstOrCreate([
                'nama_lokasi' => $nama,
            ]);
        }
    }
}