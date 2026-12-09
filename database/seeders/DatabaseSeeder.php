<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call AdminSeeder to insert the administrator account
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
