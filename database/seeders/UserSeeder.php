<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Clients
        User::factory()->count(5)->create([
            'role' => 'client',
            'password' => Hash::make('password')
        ]);

        // Freelancers
        User::factory()->count(5)->create([
            'role' => 'freelancer',
            'password' => Hash::make('password')
        ]);
    }
}