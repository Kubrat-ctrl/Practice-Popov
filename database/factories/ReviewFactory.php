<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'film_id' => Film::query()->inRandomOrder()->value('id') ?? Film::factory(),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'message' => fake()->paragraph(),
            'is_approved' => fake()->boolean(50),
        ];
    }
}
