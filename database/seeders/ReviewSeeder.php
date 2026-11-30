<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 40; $i++) {
            Review::create([
                'film_id' => Film::inRandomOrder()->value('id'),
                'user_id' => User::inRandomOrder()->value('id'),
                'message' => fake()->realText(150),
                'is_approved' => rand(0, 1),
            ]);
        }
    }
}