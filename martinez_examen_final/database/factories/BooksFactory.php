<?php

namespace Database\Factories;

use App\Models\books;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\authors;
/**
 * @extends Factory<books>
 */
class BooksFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        
        return [
            'title' => $this->faker->sentence(3, 6),
            'year' => $this->faker->year(1950, 2024),
            'author_id' => \App\Models\Authors::factory(),
        ];
    }
}
