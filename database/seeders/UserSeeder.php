<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Tama',
            'email' => 'admin@tama.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@tama.com',
            'password' => Hash::make('password'),
            'role' => 'staf',
        ]);

        User::create([
            'name' => 'Pelanggan Setia',
            'email' => 'pelanggan@tama.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);
    }
}
