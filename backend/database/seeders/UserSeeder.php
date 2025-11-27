<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder for demo users.
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo player
        User::create([
            'name' => 'Demo Player',
            'email' => 'demo@tcg.game',
            'password' => Hash::make('password'),
        ]);

        // Create AI opponent placeholder
        User::create([
            'name' => 'AI Opponent',
            'email' => 'ai@tcg.game',
            'password' => Hash::make('password'),
        ]);

        // Create test player
        User::create([
            'name' => 'Test Player',
            'email' => 'test@tcg.game',
            'password' => Hash::make('password'),
        ]);
    }
}

