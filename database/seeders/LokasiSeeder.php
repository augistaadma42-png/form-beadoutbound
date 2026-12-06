<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            'Kediri',
            'Surabaya',
            'Trenggalek',
            'Gresik',
            'Nganjuk',
            'Tulungagung',
            'Mojokerto',
            'Madiun',
            'Jombang',
            'Magetan',
            'Blitar',
            'Pacitan',
            'Pasuruan',
            'Probolinggo',
            'Batu',
            'Bojonegoro',
            'Ngawi',
            'Malang',
            'Lamongan',
            'Bromo',
        ];

        foreach ($lokasi as $nama) {
            Lokasi::firstOrCreate([
                'nama_lokasi' => $nama,
            ]);
        }
    }
}
