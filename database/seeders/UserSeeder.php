<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sakura.test'],
            [
                'name' => 'Admin Sakura',
                'password' => 'password123',
                'avatar' => '🌸',
                'is_admin' => true,
                'role' => 'admin',
                'phone' => '0812-0000-0001',
                'address' => 'Jakarta Selatan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@sakura.test'],
            [
                'name' => 'Hanami Pelanggan',
                'password' => 'password123',
                'avatar' => '🐰',
                'is_admin' => false,
                'role' => 'customer',
                'phone' => '0812-0000-0002',
                'address' => 'Jl. Melati No. 5, Jakarta',
            ]
        );
    }
}
