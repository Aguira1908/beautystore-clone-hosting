<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produks = [
            // Wardah (id_brand: 1)
            [
                'id_produk'   => 101,
                'id_brand'    => 1,
                'nama_produk' => 'Wardah Lightening Day Cream',
                'harga'       => 45000,
                'stok'        => 50,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 102,
                'id_brand'    => 1,
                'nama_produk' => 'Wardah UV Shield Sunscreen SPF 50',
                'harga'       => 38000,
                'stok'        => 40,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 103,
                'id_brand'    => 1,
                'nama_produk' => 'Wardah Exclusive Matte Lip Cream',
                'harga'       => 55000,
                'stok'        => 35,
                'gambar'      => 'default.png',
            ],

            // Emina (id_brand: 2)
            [
                'id_produk'   => 104,
                'id_brand'    => 2,
                'nama_produk' => 'Emina Bright Stuff Moisturizing Cream',
                'harga'       => 25000,
                'stok'        => 60,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 105,
                'id_brand'    => 2,
                'nama_produk' => 'Emina Sun Protection SPF 30',
                'harga'       => 29000,
                'stok'        => 45,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 106,
                'id_brand'    => 2,
                'nama_produk' => 'Emina Creamatte Lip Cream',
                'harga'       => 32000,
                'stok'        => 30,
                'gambar'      => 'default.png',
            ],

            // Somethinc (id_brand: 3)
            [
                'id_produk'   => 107,
                'id_brand'    => 3,
                'nama_produk' => 'Somethinc Niacinamide Moisture Beet Serum',
                'harga'       => 89000,
                'stok'        => 25,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 108,
                'id_brand'    => 3,
                'nama_produk' => 'Somethinc Ceramic Skin Saviour Moisturizer',
                'harga'       => 95000,
                'stok'        => 20,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 109,
                'id_brand'    => 3,
                'nama_produk' => 'Somethinc Glowing Up Sunscreen SPF 40',
                'harga'       => 79000,
                'stok'        => 30,
                'gambar'      => 'default.png',
            ],

            // Skintific (id_brand: 4)
            [
                'id_produk'   => 110,
                'id_brand'    => 4,
                'nama_produk' => 'Skintific 5X Ceramide Barrier Moisturize Gel',
                'harga'       => 115000,
                'stok'        => 20,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 111,
                'id_brand'    => 4,
                'nama_produk' => 'Skintific 2% Salicylic Acid Anti Acne Serum',
                'harga'       => 99000,
                'stok'        => 15,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 112,
                'id_brand'    => 4,
                'nama_produk' => 'Skintific Cover All Perfect Cushion',
                'harga'       => 135000,
                'stok'        => 18,
                'gambar'      => 'default.png',
            ],

            // MS Glow (id_brand: 5)
            [
                'id_produk'   => 113,
                'id_brand'    => 5,
                'nama_produk' => 'MS Glow Whitening Night Cream',
                'harga'       => 75000,
                'stok'        => 25,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 114,
                'id_brand'    => 5,
                'nama_produk' => 'MS Glow Luminous Brightening Serum',
                'harga'       => 85000,
                'stok'        => 20,
                'gambar'      => 'default.png',
            ],

            // Scarlett (id_brand: 6)
            [
                'id_produk'   => 115,
                'id_brand'    => 6,
                'nama_produk' => 'Scarlett Whitening Brightly Ever After Body Lotion',
                'harga'       => 65000,
                'stok'        => 40,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 116,
                'id_brand'    => 6,
                'nama_produk' => 'Scarlett Acne Serum',
                'harga'       => 79000,
                'stok'        => 30,
                'gambar'      => 'default.png',
            ],

            // Implora (id_brand: 7)
            [
                'id_produk'   => 117,
                'id_brand'    => 7,
                'nama_produk' => 'Implora Urban Lip Cream Matte',
                'harga'       => 22000,
                'stok'        => 50,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 118,
                'id_brand'    => 7,
                'nama_produk' => 'Implora Eyebrow Pencil 2 in 1',
                'harga'       => 15000,
                'stok'        => 55,
                'gambar'      => 'default.png',
            ],

            // Avoskin (id_brand: 8)
            [
                'id_produk'   => 119,
                'id_brand'    => 8,
                'nama_produk' => 'Avoskin Miraculous Refining Toner',
                'harga'       => 125000,
                'stok'        => 15,
                'gambar'      => 'default.png',
            ],
            [
                'id_produk'   => 120,
                'id_brand'    => 8,
                'nama_produk' => 'Avoskin Your Skin Bae Retinol Serum',
                'harga'       => 139000,
                'stok'        => 12,
                'gambar'      => 'default.png',
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
