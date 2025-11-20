<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CreateAdminBuyerSeeder extends Seeder
{
    public function run()
    {
        // Create admin
        if (!User::where('email','admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'Admin123!',
                'is_admin' => true,
                'role' => 'admin',
            ]);
        }

        // Create buyer
        if (!User::where('email','buyer@example.com')->exists()) {
            User::create([
                'name' => 'Buyer User',
                'email' => 'buyer@example.com',
                'password' => 'User123!',
                'is_admin' => false,
                'role' => 'buyer',
            ]);
        }
    }
}
