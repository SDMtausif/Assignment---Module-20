<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaperFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'authors' => fake()->name().', '.fake()->name(),
            'year' => fake()->numberBetween(2010, (int) date('Y')),
            'venue' => fake()->company().' Journal',
            'doi' => null,
            'url' => fake()->url(),
            'reading_status' => fake()->randomElement(['to_read','reading','read']),
            'added_by' => User::factory(),
        ];
    }
}
