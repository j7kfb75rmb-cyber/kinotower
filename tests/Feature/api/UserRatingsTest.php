<?php

namespace Tests\Feature\Api;

use App\Models\Rating;

class UserRatingsTest extends ApiTestCase
{
    public function test_store_creates_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        $response = $this->actingAsToken($user)
            ->postJson('/api/v1/users/' . $user->id . '/ratings', [
                'film_id' => $film->id,
                'ball' => 5,
            ])
            ->assertCreated()
            ->assertJsonPath('film.id', $film->id)
            ->assertJsonPath('film.name', 'Black Mirror')
            ->assertJsonPath('score', 5)
            ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'score', 'created_at']);

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/',
            $response->json('created_at')
        );
        $this->assertDatabaseHas('ratings', [
            'film_id' => $film->id,
            'user_id' => $user->id,
            'ball' => 5,
        ]);
    }

    public function test_store_rejects_second_rating_for_same_film(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 3]);

        $this->actingAsToken($user)
            ->postJson('/api/v1/users/' . $user->id . '/ratings', [
                'film_id' => $film->id,
                'ball' => 5,
            ])
            ->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);

        $this->assertDatabaseCount('ratings', 1);
    }

    public function test_store_validates_input(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->postJson('/api/v1/users/' . $user->id . '/ratings', [
                'film_id' => 999,
                'ball' => 6,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['film_id', 'ball']);
    }

    public function test_store_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $this->actingAsToken($user)
            ->postJson('/api/v1/users/9999/ratings', ['film_id' => $film->id, 'ball' => 5])
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_store_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->postJson('/api/v1/users/' . $user->id . '/ratings', [])->assertUnauthorized();
    }

    public function test_index_returns_only_own_ratings(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 4]);
        Rating::create(['film_id' => $film->id, 'user_id' => $other->id, 'ball' => 1]);

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/' . $user->id . '/ratings')
            ->assertOk()
            ->assertJsonCount(1, 'ratings')
            ->assertJsonPath('ratings.0.film.name', 'Black Mirror')
            ->assertJsonPath('ratings.0.score', 4)
            ->assertJsonStructure(['ratings' => ['*' => ['id', 'film' => ['id', 'name'], 'score', 'created_at']]]);
    }

    public function test_index_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/9999/ratings')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_index_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson('/api/v1/users/' . $user->id . '/ratings')->assertUnauthorized();
    }

    public function test_destroy_deletes_own_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        $rating = Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/ratings/' . $rating->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    public function test_destroy_returns_404_for_unknown_rating(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/ratings/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Rating not found']);
    }

    public function test_destroy_does_not_delete_foreign_rating(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $film = $this->makeFilm();
        $rating = Rating::create(['film_id' => $film->id, 'user_id' => $other->id, 'ball' => 5]);

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/ratings/' . $rating->id)
            ->assertNotFound()
            ->assertExactJson(['message' => 'Rating not found']);

        $this->assertDatabaseHas('ratings', ['id' => $rating->id]);
    }

    public function test_destroy_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/9999/ratings/1')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_destroy_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->deleteJson('/api/v1/users/' . $user->id . '/ratings/1')->assertUnauthorized();
    }
}
