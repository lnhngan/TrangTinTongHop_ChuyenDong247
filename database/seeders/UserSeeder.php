<?php

namespace Database\seeders;

use Illuminate\database\seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'quyen' => 0, // admin
        ]);

        // Tạo tài khoản user thường
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'quyen' => 1, // user
        ]);
    }
}