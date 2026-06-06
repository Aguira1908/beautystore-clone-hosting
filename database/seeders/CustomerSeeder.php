<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'id_customer' => 1,
                'nama'        => 'Putri Ajeng',
                'email'       => 'putri@gmail.com',
                'alamat'      => 'Jl. Mawar No. 10, Jakarta Selatan',
            ],
            [
                'id_customer' => 2,
                'nama'        => 'Siti Nurhaliza',
                'email'       => 'siti@gmail.com',
                'alamat'      => 'Jl. Melati No. 25, Bandung',
            ],
            [
                'id_customer' => 3,
                'nama'        => 'Dewi Lestari',
                'email'       => 'dewi@gmail.com',
                'alamat'      => 'Jl. Anggrek No. 5, Surabaya',
            ],
            [
                'id_customer' => 4,
                'nama'        => 'Rina Anggraini',
                'email'       => 'rina@gmail.com',
                'alamat'      => 'Jl. Dahlia No. 17, Yogyakarta',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
