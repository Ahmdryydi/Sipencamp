<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'name'     => 'Administrator',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'level'    => 'admin',
                'no_hp'    => '081234567890',
                'alamat'   => 'Basecamp SipenCamp Banjarbaru',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}