<?php

namespace Database\Factories;

use App\Models\ResearchItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgressLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'research_item_id' => ResearchItem::factory(),
            'user_id' => User::factory(),
            'log_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'hours' => fake()->randomFloat(2, 0.5, 8),
            'note' => fake()->sentence(),
        ];
    }
}
