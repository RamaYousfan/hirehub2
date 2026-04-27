<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $freelancers = User::where('role', 'freelancer')->get();

        $projects = Project::all();

        foreach ($projects as $project) {
            Review::create([
                'project_id' => $project->id,
                'freelancer_id' => $freelancers->random()->id,
                'rating' => rand(3, 5),
                'comment' => 'Great work!'
            ]);
        }
    }
}