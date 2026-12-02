<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_and_receives_a_token(): void
    {
        $this->postJson('/api/auth/register', [
            'nom' => 'Amrani', 'prenom' => 'Sara', 'email' => 'sara@example.com',
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
        ])->assertCreated()
            ->assertJsonStructure(['user' => ['id', 'email', 'role'], 'token'])
            ->assertJsonPath('user.role', 'agriculteur');

        $this->assertDatabaseHas('users', ['email' => 'sara@example.com']);
    }

    public function test_registration_is_validated(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/auth/register', [
            'email' => 'taken@example.com', 'password' => 'short', 'password_confirmation' => 'other',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nom', 'prenom', 'email', 'password']);
    }

    public function test_a_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Secret123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_a_disabled_account_cannot_log_in(): void
    {
        $user = User::factory()->inactif()->create(['password' => 'Secret123']);

        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Secret123'])
            ->assertUnprocessable();
    }

    public function test_protected_routes_require_a_token(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
        $this->getJson('/api/parcelles')->assertUnauthorized();
        $this->get('/api/parcelles')->assertUnauthorized(); // no Accept header either
    }

    public function test_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);
        $token = $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Secret123'])->json('token');

        $this->withToken($token)->getJson('/api/auth/me')->assertOk()->assertJsonPath('data.email', $user->email);
        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
