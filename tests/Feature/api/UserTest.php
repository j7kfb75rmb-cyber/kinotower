<?php

namespace Tests\Feature\Api;

use App\Models\Rating;
use App\Models\Review;

class UserTest extends ApiTestCase
{
    public function test_show_returns_user_profile(): void
    {
        $user = $this->makeUser(['fio' => 'Ivanov Ivan', 'email' => 'ivanov@ivan.kz']);
        $film = $this->makeFilm();
        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Very Good!']);
        Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/' . $user->id)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson([
                'id' => $user->id,
                'fio' => 'Ivanov Ivan',
                'email' => 'ivanov@ivan.kz',
                'birthday' => '2006-04-15',
                'gender' => ['id' => $user->gender_id, 'name' => 'Мужской'],
                'reviewCount' => 1,
                'ratingCount' => 1,
            ]);
    }

    public function test_show_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson('/api/v1/users/' . $user->id)->assertUnauthorized();
    }

    public function test_show_returns_404_for_unknown_user(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_show_forbidden_for_another_user(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();

        $this->actingAsToken($user)
            ->getJson('/api/v1/users/' . $other->id)
            ->assertForbidden();
    }

    public function test_update_changes_profile(): void
    {
        $user = $this->makeUser(['email' => 'old@ivan.kz']);
        $female = $this->gender('Женский');

        $this->actingAsToken($user)
            ->putJson('/api/v1/users', [
                'fio' => 'Petrova Anna',
                'email' => 'new@ivan.kz',
                'birthday' => '2000-01-02',
                'gender_id' => $female->id,
            ])
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'fio' => 'Petrova Anna',
            'email' => 'new@ivan.kz',
            'gender_id' => $female->id,
        ]);
    }

    public function test_update_allows_keeping_own_email(): void
    {
        $user = $this->makeUser(['email' => 'same@ivan.kz']);

        $this->actingAsToken($user)
            ->putJson('/api/v1/users', [
                'fio' => 'Ivanov Ivan',
                'email' => 'same@ivan.kz',
                'birthday' => '2006-04-15',
                'gender_id' => $user->gender_id,
            ])
            ->assertOk();
    }

    public function test_update_validates_input(): void
    {
        $user = $this->makeUser();
        $this->makeUser(['email' => 'taken@ivan.kz']);

        $this->actingAsToken($user)
            ->putJson('/api/v1/users', [
                'fio' => 'I',
                'email' => 'taken@ivan.kz',
                'birthday' => 'not-a-date',
                'gender_id' => 999,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);
    }

    public function test_update_requires_authentication(): void
    {
        $this->putJson('/api/v1/users', [])->assertUnauthorized();
    }

    public function test_destroy_soft_deletes_user_and_tokens(): void
    {
        $user = $this->makeUser();

        $this->actingAsToken($user)
            ->deleteJson('/api/v1/users')
            ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_destroy_requires_authentication(): void
    {
        $this->deleteJson('/api/v1/users')->assertUnauthorized();
    }
}