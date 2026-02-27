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

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'karimimoha0@gmail.com',
            'role' => 'admin',
            'password' => '12345678',
        ]);
        User::factory()->create([
            'name' => 'User 1',
            'email' => 'user1@example.com',
            'role' => 'user',
            'password' => '12345678',
        ]);
        User::factory()->create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'role' => 'user',
            'password' => '12345678',
        ]);
        User::factory()->create([
            'name' => 'User 3',
            'email' => 'user3@example.com',
            'role' => 'user',
            'password' => '12345678',
        ]);

    }
}
