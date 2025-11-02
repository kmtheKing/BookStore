<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Admin User
        // Create or update users so seeder can be re-run safely
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin User',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        User::updateOrCreate(['email' => 'seller@example.com'], [
            'name' => 'Seller User',
            'role' => 'seller',
            'password' => bcrypt('password'),
        ]);

        User::updateOrCreate(['email' => 'customer@example.com'], [
            'name' => 'Customer User',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);
    }
}
