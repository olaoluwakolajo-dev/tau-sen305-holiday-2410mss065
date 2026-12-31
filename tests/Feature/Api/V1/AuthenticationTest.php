<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_a_jwt(): void
    {
        $email = 'newstudent@example.test';

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'New Student',
            'email' => $email,
            'password' => 'Student@12345',
            'password_confirmation' => 'Student@12345',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Registration successful.')
            ->assertJsonPath('user.email', $email)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
        ]);
    }

    public function test_user_can_login_and_access_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.test',
            'password' => 'Student@12345',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'student@example.test',
            'password' => 'Student@12345',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Login successful.');

        $token = $response->json('access_token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_protected_endpoint_rejects_unauthenticated_users(): void
    {
        $this->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_user_can_logout_and_token_is_invalidated(): void
    {
        $user = User::factory()->create([
            'email' => 'logout@example.test',
            'password' => 'Student@12345',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'Student@12345',
        ]);

        $token = $login->json('access_token');

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Successfully logged out.');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_user_can_refresh_jwt(): void
    {
        $user = User::factory()->create([
            'email' => 'refresh@example.test',
            'password' => 'Student@12345',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'Student@12345',
        ]);

        $token = $login->json('access_token');

        $this->withToken($token)
            ->postJson('/api/v1/auth/refresh')
            ->assertOk()
            ->assertJsonPath(
                'message',
                'Token refreshed successfully.'
            )
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
            ]);
    }
}