<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(15)->create();

        // несколько удалённых пользователей, чтобы проверить восстановление
        User::inRandomOrder()->limit(3)->get()->each->delete();
    }
}