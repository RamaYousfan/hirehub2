<?php

namespace Database\Factories;

use App\Models\Bid;
use Illuminate\Database\Eloquent\Factories\Factory;

class BidFactory extends Factory
{
    protected $model = Bid::class;

    public function definition(): array
    {
        return [
            'proposal' => fake()->paragraph(),
            'amount' => fake()->numberBetween(50, 2000),
            'delivery_days' => fake()->numberBetween(3, 30),
            'status' => 'pending',
        ];
    }
}