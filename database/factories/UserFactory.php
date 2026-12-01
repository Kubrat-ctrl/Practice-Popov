<?php

namespace Database\Factories;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fio' => fake()->name(),
            'birthday' => fake()->optional()->date(),
            'gender_id' => Gender::query()->inRandomOrder()->value('id') ?? Gender::factory(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
        ];
    }
}
