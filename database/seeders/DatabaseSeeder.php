<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create or update Sarah Art Admin user
        User::updateOrCreate(
            ['email' => 'admin@sarah-art.com'],
            [
                'name' => 'Sarah Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed Categories and Artworks
        $this->call([
            CategorySeeder::class,
            ArtworkSeeder::class,
        ]);
    }
}
