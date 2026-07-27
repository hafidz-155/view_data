<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'], // Sesuai dengan screenshot kamu
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
            ]
        );
    }
}