<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        Film::factory()->count(25)->create()->each(function (Film $film) {
            $ids = Category::inRandomOrder()->limit(rand(1, 3))->pluck('id');
            $film->categories()->attach($ids);
        });
    }
}
