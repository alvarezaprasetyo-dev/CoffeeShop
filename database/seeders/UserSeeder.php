<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin',
                'email' => 'admin@coffeeshop.com',
                'password' => 'admin123',
                'role' => 'admin',
            ],
            [
                'nama' => 'Kasir',
                'email' => 'kasir@coffeeshop.com',
                'password' => 'kasir123',
                'role' => 'kasir',
            ],
            [
                'nama' => 'Manajer',
                'email' => 'manajer@coffeeshop.com',
                'password' => 'manajer123',
                'role' => 'manajer',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nama' => $data['nama'],
                    'password' => Hash::make($data['password']),
                    'role' => $data['role'],
                ]
            );
        }
    }
}