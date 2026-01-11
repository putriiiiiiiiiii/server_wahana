<?php

namespace Database\Seeders;

use App\Models\Transaksi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transaksi = [
            [
                'id_tiket' => 1,
                'metode_pembayaran' => 'cash',
                'jumlah_bayar' => 75000,
            ],
            [
                'id_tiket' => 1,
                'metode_pembayaran' => 'debit',
                'jumlah_bayar' => 50000,
            ],
            [
                'id_tiket' => 2,
                'metode_pembayaran' => 'credit',
                'jumlah_bayar' => 100000,
            ],
            [
                'id_tiket' => 3,
                'metode_pembayaran' => 'ewallet',
                'jumlah_bayar' => 60000,
            ],
            [
                'id_tiket' => 4,
                'metode_pembayaran' => 'debit',
                'jumlah_bayar' => 80000,
            ],
            [
                'id_tiket' => 5,
                'metode_pembayaran' => 'cash',
                'jumlah_bayar' => 55000,
            ],
        ];

        foreach ($transaksi as $item) {
            Transaksi::create($item);
        }
    }
}
