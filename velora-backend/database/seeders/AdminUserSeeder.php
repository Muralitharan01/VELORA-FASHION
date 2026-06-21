<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        AdminUser::firstOrCreate(
            ['email' => 'admin@velora.in'],
            [
                'name' => 'Velora Admin',
                'password' => Hash::make('Velora@2024'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
    }
}