<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create the demonstration university blog content.
        $this->call([
            CampusContentSeeder::class,
        ]);
    }
}