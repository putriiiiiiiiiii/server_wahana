<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiket = [
            [
                'id_pengunjung' => 1,
                'id_wahana' => 1,
                'tipe' => 'adult',
                'total_bayar' => 75000,
            ],
            [
                'id_pengunjung' => 1,
                'id_wahana' => 2,
                'tipe' => 'child',
                'total_bayar' => 50000,
            ],
            [
                'id_pengunjung' => 2,
                'id_wahana' => 3,
                'tipe' => 'adult',
                'total_bayar' => 100000,
            ],
            [
                'id_pengunjung' => 3,
                'id_wahana' => 4,
                'tipe' => 'student',
                'total_bayar' => 60000,
            ],
            [
                'id_pengunjung' => 4,
                'id_wahana' => 5,
                'tipe' => 'adult',
                'total_bayar' => 80000,
            ],
            [
                'id_pengunjung' => 5,
                'id_wahana' => 6,
                'tipe' => 'child',
                'total_bayar' => 55000,
            ],
        ];

        foreach ($tiket as $item) {
            Tiket::create($item);
        }
    }
}
