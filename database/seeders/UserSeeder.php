<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create single Admin User with all permissions
        // Pelanggan tidak perlu akun, mereka order sebagai guest via QR code
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'phone' => '081234567890',
            'password' => Hash::make('dsadsadsa'),
            'role' => 'admin',
            'permissions' => [
                'manage_menus' => true,
                'manage_categories' => true,
                'manage_orders' => true,
                'manage_payments' => true,
                'manage_tables' => true,
                'access_reports' => true,
            ],
        ]);
    }
}
