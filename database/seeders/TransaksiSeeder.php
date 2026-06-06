<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transaksis = [
            [
                'id_transaksi' => 1,
                'tanggal'      => '2026-06-01',
                'id_user'      => 2,
                'id_customer'  => 1,
                'total'        => 134000,
            ],
            [
                'id_transaksi' => 2,
                'tanggal'      => '2026-06-02',
                'id_user'      => 3,
                'id_customer'  => 2,
                'total'        => 214000,
            ],
            [
                'id_transaksi' => 3,
                'tanggal'      => '2026-06-03',
                'id_user'      => 4,
                'id_customer'  => 3,
                'total'        => 250000,
            ],
            [
                'id_transaksi' => 4,
                'tanggal'      => '2026-06-04',
                'id_user'      => 5,
                'id_customer'  => 4,
                'total'        => 161000,
            ],
            [
                'id_transaksi' => 5,
                'tanggal'      => '2026-06-05',
                'id_user'      => 2,
                'id_customer'  => 1,
                'total'        => 264000,
            ],
        ];

        foreach ($transaksis as $transaksi) {
            Transaksi::create($transaksi);
        }
    }
}
