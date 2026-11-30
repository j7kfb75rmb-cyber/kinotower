<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'country_id' => Country::inRandomOrder()->value('id'),
            'duration' => fake()->numberBetween(70, 200),
            'year_of_issue' => fake()->numberBetween(1980, 2026),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => null,
            'link_kinopoisk' => 'https://www.kinopoisk.ru/film/' . fake()->numberBetween(100, 9999) . '/',
            'link_video' => 'https://example.com/video/' . fake()->numberBetween(1, 9999),
        ];
    }
}