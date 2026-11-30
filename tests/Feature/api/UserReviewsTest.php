<?php

namespace Tests\Feature\Api;

use App\Models\Review;

class UserReviewsTest extends ApiTestCase
{
    public function test_store_creates_review_waiting_for_approval(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        $response = $this->actingAsToken($user)
            ->postJson('/api/v1/users/' . $user->id . '/reviews', [
                'film_id' => $film->id,
                'message' => 'Very Good!',
            ])
            ->assertCreated()
            ->assertJsonPath('film.id', $film->id)
            ->assertJsonPath('film.name', 'Black Mirror')
            ->assertJsonPath('message', 'Very Good!')
            ->assertJsonPath('is_approved', 0)
            ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'message', 'is_approved', 'created_at']);

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/',
            $response->json('created_at')
        );
        $this->assertDatabaseHas('reviews', [
            'film_id' => $film->id,
            'user_id' => $user->id,
            'is_approved' => 0,
        ]);
    }

    public function test_store_validates_input(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->postJson('/api/v1/users/' . $user->id . '/reviews', [
                'film_id' => 999,
                'message' => 'abc',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['film_id', 'message']);
    }

    public function test_store_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $this->actingAsToken($user)
            ->postJson('/api/v1/users/9999/reviews', ['film_id' => $film->id, 'message' => 'Very Good!'])
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_store_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->postJson('/api/v1/users/' . $user->id . '/reviews', [])->assertUnauthorized();
    }

    public function test_index_returns_own_reviews_with_status(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Approved', 'is_approved' => 1]);
        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Waiting', 'is_approved' => 0]);
        Review::create(['film_id' => $film->id, 'user_id' => $other->id, 'message' => 'Foreign', 'is_approved' => 1]);

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/' . $user->id . '/reviews')
            ->assertOk()
            ->assertJsonCount(2, 'reviews')
            ->assertJsonPath('reviews.0.film.name', 'Black Mirror')
            ->assertJsonPath('reviews.0.is_approved', 1)
            ->assertJsonPath('reviews.1.is_approved', 0)
            ->assertJsonStructure(['reviews' => ['*' => ['id', 'film' => ['id', 'name'], 'message', 'is_approved', 'created_at']]]);
    }

    public function test_index_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/9999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_index_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson('/api/v1/users/' . $user->id . '/reviews')->assertUnauthorized();
    }

    public function test_destroy_deletes_own_review(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        $review = Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Very Good!']);

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/reviews/' . $review->id)
            ->assertNoContent();

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    }

    public function test_destroy_returns_404_for_unknown_review(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/reviews/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Review not found']);
    }

    public function test_destroy_does_not_delete_foreign_review(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $film = $this->makeFilm();
        $review = Review::create(['film_id' => $film->id, 'user_id' => $other->id, 'message' => 'Foreign']);

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/' . $user->id . '/reviews/' . $review->id)
            ->assertNotFound()
            ->assertExactJson(['message' => 'Review not found']);

        $this->assertNotSoftDeleted('reviews', ['id' => $review->id]);
    }

    public function test_destroy_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users/9999/reviews/1')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_destroy_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->deleteJson('/api/v1/users/' . $user->id . '/reviews/1')->assertUnauthorized();
    }
}