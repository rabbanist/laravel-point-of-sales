<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@pos.com',
            'phone' => '+1-555-0100',
            'role' => 'admin',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'username' => 'manager1',
            'name' => 'Store Manager',
            'email' => 'manager@pos.com',
            'phone' => '+1-555-0101',
            'role' => 'manager',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'username' => 'cashier1',
            'name' => 'Cashier One',
            'email' => 'cashier@pos.com',
            'phone' => '+1-555-0102',
            'role' => 'cashier',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
    }
}
