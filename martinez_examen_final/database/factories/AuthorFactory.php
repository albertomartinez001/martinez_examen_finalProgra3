<?php

namespace Database\Factories;

use App\Models\authors;
use App\Models\books;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<authors>
 */
class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'nationality' => $this->faker->country(),
        ];
    }
}
