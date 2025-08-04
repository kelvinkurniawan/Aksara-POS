<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CashRegister;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     */
    public function run(): void {
        // Create admin user
        User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@aksarapos.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => TRUE,
        ]);

        // Create manager user
        User::create([
            'name'      => 'Manager User',
            'email'     => 'manager@aksarapos.com',
            'password'  => Hash::make('password'),
            'role'      => 'manager',
            'is_active' => TRUE,
        ]);

        // Create cashier user
        User::create([
            'name'      => 'Cashier User',
            'email'     => 'cashier@aksarapos.com',
            'password'  => Hash::make('password'),
            'role'      => 'cashier',
            'is_active' => TRUE,
        ]);

        // Seed categories and products
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        // Create a default cash register
        CashRegister::create([
            'name'        => 'Main Cash Register',
            'description' => 'Primary cash register for daily operations',
            'status'      => 'closed',
        ]);
    }
}
