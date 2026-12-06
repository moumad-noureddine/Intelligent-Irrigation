<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_points_to_the_react_page_and_resets_the_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->postJson('/api/auth/forgot-password', ['email' => $user->email])->assertOk();
        $this->postJson('/api/auth/forgot-password', ['email' => 'nobody@example.com'])->assertOk(); // no enumeration

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user, &$token) {
            $token = $n->token;

            return str_contains($n->toMail($user)->actionUrl, '/reinitialiser-mot-de-passe?token=');
        });

        $this->postJson('/api/auth/reset-password', ['token' => 'faux', 'email' => $user->email, 'password' => 'Nouveau123', 'password_confirmation' => 'Nouveau123'])
            ->assertUnprocessable();
        $this->postJson('/api/auth/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'Nouveau123', 'password_confirmation' => 'Nouveau123'])
            ->assertOk();
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Nouveau123'])->assertOk();
    }
}
