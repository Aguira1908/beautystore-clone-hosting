<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['id_brand' => 1, 'nama_brand' => 'Wardah'],
            ['id_brand' => 2, 'nama_brand' => 'Emina'],
            ['id_brand' => 3, 'nama_brand' => 'Somethinc'],
            ['id_brand' => 4, 'nama_brand' => 'Skintific'],
            ['id_brand' => 5, 'nama_brand' => 'MS Glow'],
            ['id_brand' => 6, 'nama_brand' => 'Scarlett'],
            ['id_brand' => 7, 'nama_brand' => 'Implora'],
            ['id_brand' => 8, 'nama_brand' => 'Avoskin'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
