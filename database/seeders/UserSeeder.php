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
                'name' => 'Administrator',
                'email' => 'admin@desa.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Operator Desa',
                'email' => 'operator@desa.test',
                'password' => Hash::make('password'),
                'role' => 'operator',
            ],
            [
                'name' => 'Kepala Desa',
                'email' => 'kades@desa.test',
                'password' => Hash::make('password'),
                'role' => 'kepala_desa',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}