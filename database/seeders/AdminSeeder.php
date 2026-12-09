<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create the administrator or update the existing account
        User::updateOrCreate(

            // Identify the administrator using their email
            ['email' => 'admin@example.com'],

            // Values to insert or update
            [
                'name' => 'Admin',

                // Hash the administrator password
                'password' => Hash::make('Admin@123'),

                // Assign administrator role
                'role' => 'admin',
            ]
        );
    }
}
