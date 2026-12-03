<?php

namespace Tests\Feature;

use App\Models\Culture;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\ZoneIrrigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ZoneCultureCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Parcelle $parcelle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->parcelle = Parcelle::factory()->for($this->user, 'proprietaire')->create(['superficie' => 3]);
        Sanctum::actingAs($this->user);
    }

    public function test_zone_crud(): void
    {
        $id = $this->postJson('/api/zones', [
            'parcelle_id' => $this->parcelle->id, 'nom' => 'Serre A', 'superficie' => 1.5, 'type_irrigation' => 'goutte_a_goutte',
        ])->assertCreated()->json('data.id');

        $this->putJson("/api/zones/{$id}", [
            'parcelle_id' => $this->parcelle->id, 'nom' => 'Serre A1', 'superficie' => 2, 'type_irrigation' => 'aspersion',
        ])->assertOk()->assertJsonPath('data.type_irrigation', 'aspersion');

        $this->getJson('/api/zones?parcelle_id='.$this->parcelle->id)->assertJsonCount(1, 'data');
        $this->deleteJson("/api/zones/{$id}")->assertNoContent();
    }

    public function test_zone_surface_cannot_exceed_parcelle_surface(): void
    {
        ZoneIrrigation::factory()->for($this->parcelle)->create(['superficie' => 2.5]);

        $this->postJson('/api/zones', [
            'parcelle_id' => $this->parcelle->id, 'nom' => 'Trop grande', 'superficie' => 1, 'type_irrigation' => 'pivot',
        ])->assertUnprocessable()->assertJsonValidationErrors('superficie');
    }

    public function test_zone_cannot_be_attached_to_another_users_parcelle(): void
    {
        $foreign = Parcelle::factory()->create();

        $this->postJson('/api/zones', [
            'parcelle_id' => $foreign->id, 'nom' => 'Intrusion', 'type_irrigation' => 'pivot',
        ])->assertUnprocessable()->assertJsonValidationErrors('parcelle_id');
    }

    public function test_culture_crud_and_zone_consistency(): void
    {
        $zone = ZoneIrrigation::factory()->for($this->parcelle)->create();
        $otherZone = ZoneIrrigation::factory()->for(Parcelle::factory()->for($this->user, 'proprietaire'))->create();

        $payload = [
            'parcelle_id' => $this->parcelle->id, 'zone_id' => $zone->id, 'nom' => 'Tomate', 'variete' => 'Ercole',
            'date_plantation' => '2026-09-01', 'date_recolte_prevue' => '2027-01-15', 'statut' => 'en_croissance',
        ];

        $id = $this->postJson('/api/cultures', $payload)->assertCreated()->json('data.id');

        $this->postJson('/api/cultures', [...$payload, 'zone_id' => $otherZone->id])
            ->assertUnprocessable()->assertJsonValidationErrors('zone_id');

        $this->postJson('/api/cultures', [...$payload, 'date_recolte_prevue' => '2026-08-01'])
            ->assertUnprocessable()->assertJsonValidationErrors('date_recolte_prevue');

        $this->putJson("/api/cultures/{$id}", [...$payload, 'statut' => 'recoltee'])->assertOk()->assertJsonPath('data.statut', 'recoltee');
        $this->getJson('/api/cultures?statut=recoltee')->assertJsonCount(1, 'data');
        $this->deleteJson("/api/cultures/{$id}")->assertNoContent();
        $this->assertSame(0, Culture::count());
    }
}
