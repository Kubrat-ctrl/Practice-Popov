<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->words(3, true)),
            'country_id' => Country::query()->inRandomOrder()->value('id') ?? Country::factory(),
            'duration' => fake()->numberBetween(80, 180),
            'year_of_issue' => fake()->numberBetween(1990, 2026),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => null,
            'link_kinopoisk' => fake()->url(),
            'link_video' => fake()->url(),
        ];
    }
}
