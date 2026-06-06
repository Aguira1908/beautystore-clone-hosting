<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id_user'  => 1,
                'nama'     => 'Admin',
                'email'    => 'admin@beautystore.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'id_user'  => 2,
                'nama'     => 'Putri Ajeng',
                'email'    => 'putri@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'id_user'  => 3,
                'nama'     => 'Siti Nurhaliza',
                'email'    => 'siti@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'id_user'  => 4,
                'nama'     => 'Dewi Lestari',
                'email'    => 'dewi@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'id_user'  => 5,
                'nama'     => 'Rina Anggraini',
                'email'    => 'rina@gmail.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
