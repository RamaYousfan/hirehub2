<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use  Database\Seeders\UserSeeder;
use Database\Seeders\SkillSeeder;
use Database\Seeders\FreelancerSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ReviewSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SkillSeeder::class,
            FreelancerSeeder::class,
            ProjectSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}