<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResearchItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'researcher_id' => User::factory(),
            'created_by' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'type' => fake()->randomElement(['reading','experiment','writing']),
            'status' => fake()->randomElement(['planned','in_progress','blocked','done']),
            'priority' => fake()->randomElement(['low','medium','high']),
            'due_date' => fake()->optional()->dateTimeBetween('today', '+6 months'),
            'blocked_reason' => null,
        ];
    }
}
