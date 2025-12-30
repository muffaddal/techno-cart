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
        // Create admin user for receiving email notifications
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@ecommerce.local',
            'is_admin' => true,
        ]);

        // Create a regular test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'is_admin' => false,
        ]);

        // Seed products
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
