<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Original Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'aldriebaquiran15@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // 2. New User (Added)
        \App\Models\User::factory()->create([
            'name' => 'Client Admin',
            'email' => 'clientadmin@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
