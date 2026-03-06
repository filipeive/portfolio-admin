<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'filipedomingos198@gmail.com'],
            [
                'name' => 'Filipe Domingos',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
