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
            ['email' => 'admin@lspfutsal.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
                'registration_status' => 'approved',
            ]
        );
        // Akun Demo Customer
        User::updateOrCreate(
            ['email' => 'customer@lspfutsal.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('Customer123!'),
                'role' => 'customer',
                'status' => 'approved',
            ]
        );
    }
}