<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Note;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Use updateOrCreate to avoid duplicate errors
        User::updateOrCreate(
            ['email' => 'test@example.com'], // Search by email
            [
                'id' => 1,
                'name' => 'Test User',
                'password' => bcrypt('pass123'),
            ]
        );

        // Delete existing notes before creating new ones
        Note::truncate();
        
        Note::factory(100)->create();
    }
}