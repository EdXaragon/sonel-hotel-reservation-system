<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sonelhotel.com'],
            [
                'name' => 'Sonel Hotel Admin',
                'password' => Hash::make('SonelAdmin2026!'),
                'role' => 'admin',
            ]
        );
    }
}