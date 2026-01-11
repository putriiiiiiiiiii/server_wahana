<?php

namespace Database\Seeders;

use App\Models\Pengunjung;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengunjungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pengunjung = [
            [
                'nama' => 'Ahmad Rizki',
                'kontak' => '081234567890',
                'email' => 'ahmad@example.com',
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'kontak' => '082345678901',
                'email' => 'siti@example.com',
            ],
            [
                'nama' => 'Budi Santoso',
                'kontak' => '083456789012',
                'email' => 'budi@example.com',
            ],
            [
                'nama' => 'Dina Rahmawati',
                'kontak' => '084567890123',
                'email' => 'dina@example.com',
            ],
            [
                'nama' => 'Eka Putra',
                'kontak' => '085678901234',
                'email' => 'eka@example.com',
            ],
        ];

        foreach ($pengunjung as $item) {
            Pengunjung::create($item);
        }
    }
}
