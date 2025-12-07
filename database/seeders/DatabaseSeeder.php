<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed admin account
        $this->call(AdminSeeder::class);

        // Seed demo data (optional - comment out for production)
        $this->call(DemoDataSeeder::class);
    }
}
