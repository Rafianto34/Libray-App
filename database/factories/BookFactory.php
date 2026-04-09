<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'genre' => fake()->word(),
            'author_id' => Author::factory(),
            'publisher_id' => Publisher::factory(),
            'published_year' => fake()->year(),
        ];
    }
}
