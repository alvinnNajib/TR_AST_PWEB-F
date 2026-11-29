<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Mencegah error duplikat jika seeder dijalankan 2x
            [
                'name'     => 'Admin',
                'password' => Hash::make('password123'), // Silakan ganti passwordnya
            ]
        );
    }
}
