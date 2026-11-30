<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Rating;
use App\Models\Review;

class FilmsTest extends ApiTestCase
{
    private const ISO = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/';

    public function test_list_has_expected_structure_and_defaults(): void
    {
        foreach (range(1, 12) as $i) {
            $this->makeFilm(['name' => sprintf('Film %02d', $i)]);
        }

        $this->getJson('/api/v1/films')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('page', 1)
            ->assertJsonPath('size', 10)
            ->assertJsonPath('total', 12)
            ->assertJsonPath('films.0.name', 'Film 01')
            ->assertJsonCount(10, 'films')
            ->assertJsonStructure([
                'films' => ['*' => [
                    'id', 'name', 'duration', 'year_of_issue', 'age',
                    'link_img', 'link_kinopoisk', 'link_video', 'created_at',
                    'country' => ['id', 'name'],
                    'categories',
                    'ratingAvg', 'reviewCount',
                ]],
            ]);
    }

    public function test_list_pagination(): void
    {
        foreach (range(1, 12) as $i) {
            $this->makeFilm(['name' => sprintf('Film %02d', $i)]);
        }

        $this->getJson('/api/v1/films?page=3&size=5')
            ->assertOk()
            ->assertJsonPath('page', 3)
            ->assertJsonPath('size', 2)
            ->assertJsonPath('total', 12)
            ->assertJsonCount(2, 'films');
    }

    public function test_list_filter_by_category(): void
    {
        $category = Category::create(['name' => 'Drama']);
        $inCategory = $this->makeFilm(['name' => 'In category']);
        $this->makeFilm(['name' => 'Without category']);
        $inCategory->categories()->attach($category->id);

        $this->getJson('/api/v1/films?category=' . $category->id)
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $inCategory->id)
            ->assertJsonPath('films.0.categories.0.name', 'Drama');
    }

    public function test_list_filter_by_country(): void
    {
        $france = Country::create(['name' => 'France']);
        $french = $this->makeFilm(['name' => 'French film', 'country_id' => $france->id]);
        $this->makeFilm(['name' => 'Other film']);

        $this->getJson('/api/v1/films?country=' . $france->id)
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $french->id)
            ->assertJsonPath('films.0.country.name', 'France');
    }

    public function test_list_search_by_name(): void
    {
        $this->makeFilm(['name' => 'Black Mirror']);
        $this->makeFilm(['name' => 'Matrix']);

        $this->getJson('/api/v1/films?search=mirror')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Black Mirror');
    }

    public function test_list_sort_by_name_desc(): void
    {
        $this->makeFilm(['name' => 'B']);
        $this->makeFilm(['name' => 'A']);
        $this->makeFilm(['name' => 'C']);

        $this->getJson('/api/v1/films?sortBy=name&sortDir=desc')
            ->assertOk()
            ->assertJsonPath('films.0.name', 'C')
            ->assertJsonPath('films.1.name', 'B')
            ->assertJsonPath('films.2.name', 'A');
    }

    public function test_list_sort_by_year(): void
    {
        $this->makeFilm(['name' => 'New', 'year_of_issue' => 2024]);
        $this->makeFilm(['name' => 'Old', 'year_of_issue' => 1999]);

        $this->getJson('/api/v1/films?sortBy=year&sortDir=asc')
            ->assertOk()
            ->assertJsonPath('films.0.name', 'Old')
            ->assertJsonPath('films.1.name', 'New');
    }

    public function test_list_sort_by_rating(): void
    {
        $user = $this->makeUser();
        $low = $this->makeFilm(['name' => 'Low']);
        $high = $this->makeFilm(['name' => 'High']);

        Rating::create(['film_id' => $low->id, 'user_id' => $user->id, 'ball' => 2]);
        Rating::create(['film_id' => $high->id, 'user_id' => $user->id, 'ball' => 5]);

        $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
            ->assertOk()
            ->assertJsonPath('films.0.name', 'High')
            ->assertJsonPath('films.1.name', 'Low');
    }

    public function test_show_returns_film_with_rating_and_review_count(): void
    {
        $category = Category::create(['name' => 'Drama']);
        $film = $this->makeFilm(['name' => 'Black Mirror']);
        $film->categories()->attach($category->id);

        $first = $this->makeUser();
        $second = $this->makeUser();
        Rating::create(['film_id' => $film->id, 'user_id' => $first->id, 'ball' => 4]);
        Rating::create(['film_id' => $film->id, 'user_id' => $second->id, 'ball' => 5]);
        Review::create(['film_id' => $film->id, 'user_id' => $first->id, 'message' => 'Good film', 'is_approved' => 1]);
        Review::create(['film_id' => $film->id, 'user_id' => $second->id, 'message' => 'Not shown', 'is_approved' => 0]);

        $response = $this->getJson('/api/v1/films/' . $film->id)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('id', $film->id)
            ->assertJsonPath('name', 'Black Mirror')
            ->assertJsonPath('link_img', null)
            ->assertJsonPath('country.name', 'Kazakhstan')
            ->assertJsonPath('categories.0.name', 'Drama')
            ->assertJsonPath('ratingAvg', 4.5)
            ->assertJsonPath('reviewCount', 1);

        $this->assertMatchesRegularExpression(self::ISO, $response->json('created_at'));
    }

    public function test_show_returns_404_for_unknown_film(): void
    {
        $this->getJson('/api/v1/films/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }

    public function test_film_reviews_return_only_approved(): void
    {
        $film = $this->makeFilm();
        $user = $this->makeUser(['fio' => 'Petrov Petr']);

        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Approved one', 'is_approved' => 1]);
        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Hidden one', 'is_approved' => 0]);

        $response = $this->getJson('/api/v1/films/' . $film->id . '/reviews')
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Approved one')
            ->assertJsonPath('reviews.0.user.fio', 'Petrov Petr')
            ->assertJsonStructure(['reviews' => ['*' => ['id', 'user' => ['id', 'fio'], 'message', 'created_at']]]);

        $this->assertMatchesRegularExpression(self::ISO, $response->json('reviews.0.created_at'));
    }

    public function test_film_reviews_return_404_for_unknown_film(): void
    {
        $this->getJson('/api/v1/films/9999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }
}