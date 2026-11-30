<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;

class DictionariesTest extends ApiTestCase
{
    public function test_categories_list_with_parent_and_film_count(): void
    {
        $parent = Category::create(['name' => 'Action']);
        $child = Category::create(['name' => 'Western', 'parent_id' => $parent->id]);
        $this->makeFilm()->categories()->attach($child->id);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonCount(2, 'categories')
            ->assertJsonPath('categories.0.name', 'Action')
            ->assertJsonPath('categories.0.parentCategory', null)
            ->assertJsonPath('categories.0.filmCount', 0)
            ->assertJsonPath('categories.1.parentCategory.name', 'Action')
            ->assertJsonPath('categories.1.filmCount', 1);
    }

    public function test_countries_list_with_film_count(): void
    {
        $this->makeFilm();
        $this->makeFilm();
        Country::create(['name' => 'France']);

        $this->getJson('/api/v1/countries')
            ->assertOk()
            ->assertJsonCount(2, 'countries')
            ->assertJsonPath('countries.0.name', 'Kazakhstan')
            ->assertJsonPath('countries.0.filmCount', 2)
            ->assertJsonPath('countries.1.filmCount', 0);
    }

    public function test_genders_list(): void
{
    $male = Gender::create(['name' => 'Мужской']);
    $female = Gender::create(['name' => 'Женский']);

    $this->getJson('/api/v1/genders')
        ->assertOk()
        ->assertExactJson([
            'genders' => [
                ['id' => $male->id, 'name' => 'Мужской'],
                ['id' => $female->id, 'name' => 'Женский'],
            ],
        ]);
}
}