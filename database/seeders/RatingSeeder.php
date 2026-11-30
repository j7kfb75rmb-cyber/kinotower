<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 40; $i++) {
            Rating::updateOrCreate(
                [
                    'film_id' => Film::inRandomOrder()->value('id'),
                    'user_id' => User::inRandomOrder()->value('id'),
                ],
                ['ball' => rand(1, 10)]
            );
        }
    }
}