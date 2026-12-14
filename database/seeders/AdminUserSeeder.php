<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'tolgakartal@tprojects.com'],
            [
                'name' => 'Tolga Kartal',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                // Tablonda rol sütunu varsa kendi sütun adına göre açabilirsin:
                // 'role' => 'admin',
                // 'is_admin' => true,
            ]
        );
    }
}