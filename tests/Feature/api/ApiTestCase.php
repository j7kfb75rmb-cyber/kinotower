<?php

namespace Tests\Feature\Api;

use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected function gender(string $name = 'Мужской'): Gender
    {
        return Gender::firstOrCreate(['name' => $name]);
    }

    protected function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'fio' => 'Ivanov Ivan',
            'birthday' => '2006-04-15',
            'gender_id' => $this->gender()->id,
            'email' => 'user' . uniqid() . '@test.kz',
            'password' => 'asdf1234',
        ], $attributes));
    }

    protected function makeFilm(array $attributes = []): Film
    {
        $country = Country::firstOrCreate(['name' => 'Kazakhstan']);

        return Film::create(array_merge([
            'name' => 'Film ' . uniqid(),
            'country_id' => $country->id,
            'duration' => 120,
            'year_of_issue' => 2020,
            'age' => 16,
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.com/video',
        ], $attributes));
    }

    /** Подставляет Bearer токен пользователя в следующие запросы. */
    protected function actingAsToken(User $user): static
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken($user->createToken('test')->plainTextToken);
    }
}