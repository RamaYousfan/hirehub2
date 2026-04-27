<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FreelancerProfile;
use Illuminate\Database\Seeder;

class FreelancerSeeder extends Seeder
{
    public function run(): void
    {
        $freelancers = User::where('role', 'freelancer')->get();

        foreach ($freelancers as $user) {
            FreelancerProfile::create([
                'user_id' => $user->id,
                'bio' => 'Experienced freelancer',
                'hourly_rate' => rand(10, 50),
                'availability_status' => 'available',
                'is_verified' => true,
                'rating' => rand(40, 50) / 10
            ]);

            // attach random skills
            $skills = \App\Models\Skill::inRandomOrder()->take(3)->pluck('id');
            $user->skills()->attach($skills);
        }
    }
}