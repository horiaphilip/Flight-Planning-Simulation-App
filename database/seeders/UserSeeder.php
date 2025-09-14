<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Horia Radulescu',
            'email' => 'admin1@example.com',
            'password' => Hash::make('admin'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Mattia Motta',
            'email' => 'admin2@example.com',
            'password' => Hash::make('admin'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Susan Mayer',
            'email' => 'user1@example.com',
            'password' => Hash::make('user'),
            'role' => 'user'
        ]);

        User::create([
            'name' => 'Cynthia Jason',
            'email' => 'user2@example.com',
            'password' => Hash::make('user'),
            'role' => 'user'
        ]);
    }
}
