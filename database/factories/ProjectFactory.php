<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'budget_type' => fake()->randomElement(['hourly', 'fixed']),
            'budget' => fake()->numberBetween(50, 5000),
            'deadline' => fake()->dateTimeBetween('+1 week', '+2 months'),
            'status' => 'open',
        ];
    }
}