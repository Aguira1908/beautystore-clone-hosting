<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetailTransaksi;

class DetailTransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $details = [
            // Transaksi 1 — Putri: Wardah Day Cream (45000) + Somethinc Serum (89000) = 134000
            [
                'id_detail'    => 1,
                'id_transaksi' => 1,
                'id_produk'    => 101,
                'jumlah'       => 1,
                'subtotal'     => 45000,
            ],
            [
                'id_detail'    => 2,
                'id_transaksi' => 1,
                'id_produk'    => 107,
                'jumlah'       => 1,
                'subtotal'     => 89000,
            ],

            // Transaksi 2 — Siti: Skintific Moisturizer (115000) + Skintific Serum (99000) = 214000
            [
                'id_detail'    => 3,
                'id_transaksi' => 2,
                'id_produk'    => 110,
                'jumlah'       => 1,
                'subtotal'     => 115000,
            ],
            [
                'id_detail'    => 4,
                'id_transaksi' => 2,
                'id_produk'    => 111,
                'jumlah'       => 1,
                'subtotal'     => 99000,
            ],

            // Transaksi 3 — Dewi: Skintific Cushion (135000) + Skintific Moisturizer (115000) = 250000
            [
                'id_detail'    => 5,
                'id_transaksi' => 3,
                'id_produk'    => 112,
                'jumlah'       => 1,
                'subtotal'     => 135000,
            ],
            [
                'id_detail'    => 6,
                'id_transaksi' => 3,
                'id_produk'    => 110,
                'jumlah'       => 1,
                'subtotal'     => 115000,
            ],

            // Transaksi 4 — Rina: Implora Lip Cream (22000) + Avoskin Retinol (139000) = 161000
            [
                'id_detail'    => 7,
                'id_transaksi' => 4,
                'id_produk'    => 117,
                'jumlah'       => 1,
                'subtotal'     => 22000,
            ],
            [
                'id_detail'    => 8,
                'id_transaksi' => 4,
                'id_produk'    => 120,
                'jumlah'       => 1,
                'subtotal'     => 139000,
            ],

            // Transaksi 5 — Putri: Avoskin Toner (125000) + Avoskin Retinol (139000) = 264000
            [
                'id_detail'    => 9,
                'id_transaksi' => 5,
                'id_produk'    => 119,
                'jumlah'       => 1,
                'subtotal'     => 125000,
            ],
            [
                'id_detail'    => 10,
                'id_transaksi' => 5,
                'id_produk'    => 120,
                'jumlah'       => 1,
                'subtotal'     => 139000,
            ],
        ];

        foreach ($details as $detail) {
            DetailTransaksi::create($detail);
        }
    }
}
