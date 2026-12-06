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
        // User::factory(10)->create();

          User::updateOrCreate(
        ['email' => 'admin@devassess.test'],
        [
            'name' => 'Admin',
            'password' => 'password',   // hashed automatically by the 'hashed' cast
            'role' => 'admin',
            'is_active' => true,
        ]
    );

    User::updateOrCreate(
        ['email' => 'dev@devassess.test'],
        [
            'name' => 'Test Developer',
            'password' => 'password',
            'role' => 'developer',
            'level' => 'junior',
            'is_active' => true,
        ]
    );
    }
}
