<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🔹 Buat user test
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // jangan lupa password
        ]);

        // 🔹 Jalankan DatasetSeeder untuk data dummy
        $this->call(\Database\Seeders\DatasetSeeder::class);
    }
}
