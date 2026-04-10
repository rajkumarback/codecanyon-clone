<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@codecanyon.local'],
            [
                'name' => 'Site Admin',
                'role' => 'admin',
                'password' => Hash::make('admin12345'),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'author@codecanyon.local'],
            [
                'name' => 'Demo Author',
                'role' => 'author',
                'password' => Hash::make('author12345'),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'user@codecanyon.local'],
            [
                'name' => 'Demo User',
                'role' => 'user',
                'password' => Hash::make('user12345'),
            ],
        );

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
        ]);
    }
}
