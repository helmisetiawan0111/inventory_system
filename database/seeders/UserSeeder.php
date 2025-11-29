<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@inventory.com',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Admin Gudang Utama',
                'email' => 'admingudang@inventory.com',
                'password' => bcrypt('password'),
                'role' => 'admin_gudang',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Kasir Toko',
                'email' => 'kasir@inventory.com',
                'password' => bcrypt('password'),
                'role' => 'kasir',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Admin Gudang Cabang',
                'email' => 'admin2@inventory.com',
                'password' => bcrypt('password'),
                'role' => 'admin_gudang',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Kasir Cabang',
                'email' => 'kasir2@inventory.com',
                'password' => bcrypt('password'),
                'role' => 'kasir',
                'email_verified_at' => now(),
            ]
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
