<?php

namespace Tests\Feature\Api;

use App\Models\User;

class AuthTest extends ApiTestCase
{
    private function signupData(array $overrides = []): array
    {
        return array_merge([
            'fio' => 'Ivanov Ivan',
            'email' => 'ivanov@ivan.kz',
            'password' => 'asdf1234',
            'birthday' => '2006-04-15',
            'gender_id' => $this->gender()->id,
        ], $overrides);
    }

    public function test_signup_creates_user_and_returns_token(): void
    {
        $this->postJson('/api/v1/auth/signup', $this->signupData())
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);

        $user = User::where('email', 'ivanov@ivan.kz')->first();
        $this->assertNotNull($user);
        $this->assertNotSame('asdf1234', $user->password);
    }

    public function test_signup_validates_required_fields(): void
    {
        $this->postJson('/api/v1/auth/signup', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
    }

    public function test_signup_validates_field_rules(): void
    {
        $this->postJson('/api/v1/auth/signup', $this->signupData([
            'fio' => 'I',
            'email' => 'not-an-email',
            'password' => '123',
            'gender_id' => 999,
        ]))->assertUnprocessable()
            ->assertJsonValidationErrors(['fio', 'email', 'password', 'gender_id']);
    }

    public function test_signup_rejects_duplicate_email(): void
    {
        $this->makeUser(['email' => 'ivanov@ivan.kz']);

        $this->postJson('/api/v1/auth/signup', $this->signupData())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_signin_returns_token_for_valid_credentials(): void
    {
        $user = $this->makeUser(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'ivanov@ivan.kz',
            'password' => 'asdf1234',
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);
    }

    public function test_signin_returns_401_for_wrong_password(): void
    {
        $this->makeUser(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'ivanov@ivan.kz',
            'password' => 'wrong-password',
        ])->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }

    public function test_signin_returns_401_for_unknown_email(): void
    {
        $this->postJson('/api/v1/auth/signin', [
            'email' => 'nobody@ivan.kz',
            'password' => 'asdf1234',
        ])->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }

    public function test_signout_deletes_current_token(): void
    {
        $this->makeUser(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

        $token = $this->postJson('/api/v1/auth/signin', [
            'email' => 'ivanov@ivan.kz',
            'password' => 'asdf1234',
        ])->json('token');

        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($token)
            ->postJson('/api/v1/auth/signout')
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_signout_requires_authentication(): void
    {
        $this->postJson('/api/v1/auth/signout')->assertUnauthorized();
    }
}