<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a regular user
        User::factory()->create([
            'username' => 'faliwnder',
            'email' => 'faliwnder@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'user',
        ]);

        // Create an admin user
        User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        Post::factory(20)->create();
    }
}
