<?php

namespace Tests\Feature;

use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_access_admin_routes(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/admin/utilisateurs')->assertForbidden();
        $this->getJson('/api/admin/journaux')->assertForbidden();
    }

    public function test_admin_lists_filters_and_disables_users(): void
    {
        $admin = User::factory()->administrateur()->create();
        $farmer = User::factory()->create(['nom' => 'Ouali']);
        $farmer->createToken('spa');
        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/utilisateurs?search=Ouali')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/admin/utilisateurs?role=administrateur')->assertJsonCount(1, 'data');

        $this->patchJson("/api/admin/utilisateurs/{$farmer->id}", ['actif' => false])->assertOk()->assertJsonPath('data.actif', false);
        $this->assertSame(0, $farmer->tokens()->count()); // disabled account is logged out
        $this->assertDatabaseHas('journal_activites', ['action' => 'utilisateur.modification', 'user_id' => $admin->id]);

        $this->patchJson("/api/admin/utilisateurs/{$admin->id}", ['actif' => false])->assertUnprocessable();
    }

    public function test_activity_log_records_authentication_and_crud(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'bad'])->assertUnprocessable();
        $token = $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Secret123'])->json('token');

        $this->withToken($token)->postJson('/api/parcelles', [
            'nom' => 'Journalisée', 'superficie' => 1, 'type_sol' => 'Sableux', 'statut' => 'active',
        ])->assertCreated();

        $this->assertEqualsCanonicalizing(
            ['auth.echec_connexion', 'auth.connexion', 'parcelle.creation'],
            JournalActivite::pluck('action')->all()
        );

        $this->app['auth']->forgetGuards();
        Sanctum::actingAs(User::factory()->administrateur()->create());
        $this->getJson('/api/admin/journaux?niveau=AVERTISSEMENT')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.action', 'auth.echec_connexion');
    }
}
