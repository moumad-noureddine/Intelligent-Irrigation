<?php

namespace Tests\Feature;

use App\Models\Parcelle;
use App\Models\User;
use App\Models\ZoneIrrigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ParcelleCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    private function payload(array $override = []): array
    {
        return [
            'nom' => 'Serre Est', 'localisation' => 'Biougra', 'superficie' => 2.5,
            'type_sol' => 'Sableux', 'statut' => 'active', ...$override,
        ];
    }

    public function test_create_parcelle(): void
    {
        $this->postJson('/api/parcelles', $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.nom', 'Serre Est')
            ->assertJsonPath('data.superficie', 2.5);

        $this->assertDatabaseHas('parcelles', ['nom' => 'Serre Est', 'user_id' => $this->user->id]);
    }

    public function test_create_parcelle_is_validated(): void
    {
        $this->postJson('/api/parcelles', ['superficie' => -3, 'statut' => 'inconnu'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nom', 'superficie', 'type_sol', 'statut']);
    }

    public function test_list_is_paginated_searchable_and_filterable(): void
    {
        Parcelle::factory()->for($this->user, 'proprietaire')->create(['nom' => 'Verger Agrumes', 'statut' => 'active']);
        Parcelle::factory()->for($this->user, 'proprietaire')->create(['nom' => 'Serre Tomates', 'statut' => 'en_jachere']);
        Parcelle::factory()->count(3)->create(); // other owners

        $this->getJson('/api/parcelles')->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('meta.total', 2);
        $this->getJson('/api/parcelles?search=agrumes')->assertJsonCount(1, 'data')->assertJsonPath('data.0.nom', 'Verger Agrumes');
        $this->getJson('/api/parcelles?statut=en_jachere')->assertJsonCount(1, 'data');
        $this->getJson('/api/parcelles?sort=nom&direction=desc')->assertJsonPath('data.0.nom', 'Verger Agrumes');
    }

    public function test_read_update_and_delete_parcelle(): void
    {
        $parcelle = Parcelle::factory()->for($this->user, 'proprietaire')->create();
        ZoneIrrigation::factory()->for($parcelle)->create();

        $this->getJson("/api/parcelles/{$parcelle->id}")->assertOk()->assertJsonCount(1, 'data.zones');

        $this->putJson("/api/parcelles/{$parcelle->id}", $this->payload(['nom' => 'Renommée']))
            ->assertOk()->assertJsonPath('data.nom', 'Renommée');

        $this->deleteJson("/api/parcelles/{$parcelle->id}")->assertNoContent();
        $this->assertDatabaseMissing('parcelles', ['id' => $parcelle->id]);
        $this->assertDatabaseCount('zones_irrigation', 0); // ON DELETE CASCADE
    }

    public function test_cannot_modify_another_users_parcelle(): void
    {
        $other = Parcelle::factory()->create();

        $this->putJson("/api/parcelles/{$other->id}", $this->payload())->assertForbidden();
        $this->deleteJson("/api/parcelles/{$other->id}")->assertForbidden();
    }
}
