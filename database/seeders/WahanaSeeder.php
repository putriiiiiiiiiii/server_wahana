<?php

namespace Database\Seeders;

use App\Models\Wahana;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WahanaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wahana = [
            [
                'nama' => 'Roller Coaster',
                'kapasitas' => 20,
                'harga' => 75000,
            ],
            [
                'nama' => 'Taman Bermain Anak',
                'kapasitas' => 30,
                'harga' => 50000,
            ],
            [
                'nama' => 'Pertunjukan Seni',
                'kapasitas' => 100,
                'harga' => 100000,
            ],
            [
                'nama' => 'Kolam Renang',
                'kapasitas' => 50,
                'harga' => 60000,
            ],
            [
                'nama' => 'Kuda Putar',
                'kapasitas' => 40,
                'harga' => 80000,
            ],
            [
                'nama' => 'Bianglala',
                'kapasitas' => 60,
                'harga' => 55000,
            ],
        ];

        foreach ($wahana as $item) {
            Wahana::create($item);
        }
    }
}
