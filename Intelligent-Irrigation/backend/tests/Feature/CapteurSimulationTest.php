<?php

namespace Tests\Feature;

use App\Models\Capteur;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\ZoneIrrigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CapteurSimulationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private ZoneIrrigation $zone;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $parcelle = Parcelle::factory()->for($this->user, 'proprietaire')->create();
        $this->zone = ZoneIrrigation::factory()->for($parcelle)->create();
        Sanctum::actingAs($this->user);
    }

    public function test_sensor_crud_with_default_unit(): void
    {
        $id = $this->postJson('/api/capteurs', [
            'zone_id' => $this->zone->id, 'reference' => 'CAP-T-1', 'type' => 'HUMIDITE_SOL', 'etat' => 'ACTIF',
        ])->assertCreated()->assertJsonPath('data.unite', '%')->json('data.id');

        $this->postJson('/api/capteurs', ['zone_id' => $this->zone->id, 'reference' => 'CAP-T-1', 'type' => 'X', 'etat' => 'ACTIF'])
            ->assertUnprocessable()->assertJsonValidationErrors(['reference', 'type']);

        $this->putJson("/api/capteurs/{$id}", [
            'zone_id' => $this->zone->id, 'reference' => 'CAP-T-1', 'type' => 'HUMIDITE_SOL', 'etat' => 'EN_MAINTENANCE',
        ])->assertOk()->assertJsonPath('data.en_ligne', false);

        $this->deleteJson("/api/capteurs/{$id}")->assertNoContent();
    }

    public function test_simulation_creates_readings_flagged_as_simulated_and_raises_alerts(): void
    {
        $capteur = Capteur::create(['zone_id' => $this->zone->id, 'reference' => 'CAP-S', 'type' => 'HUMIDITE_SOL', 'unite' => '%', 'etat' => 'ACTIF']);
        $capteur->mesures()->create(['valeur' => 12, 'horodatage' => now()->subHour(), 'source' => 'simulation']);
        $this->zone->parcelle->seuils()->create(['grandeur' => 'HUMIDITE_SOL', 'valeur_min' => 30, 'valeur_max' => 70]);
        Capteur::create(['zone_id' => $this->zone->id, 'reference' => 'CAP-OFF', 'type' => 'TEMPERATURE', 'unite' => '°C', 'etat' => 'HORS_LIGNE']);

        $this->postJson('/api/simulation/mesures')
            ->assertOk()
            ->assertJsonPath('mesures', 1)   // offline sensor ignored
            ->assertJsonPath('alertes', 1)
            ->assertJsonPath('simulation', true);

        $this->assertDatabaseHas('mesures', ['capteur_id' => $capteur->id, 'source' => 'simulation']);
        $this->assertDatabaseHas('alertes', ['type' => 'SEUIL_DEPASSE', 'acquittee' => false]);

        // Second run: the unacknowledged alert is not duplicated.
        $this->postJson('/api/simulation/mesures')->assertJsonPath('alertes', 0);
    }

    public function test_manual_reading_and_history(): void
    {
        $capteur = Capteur::create(['zone_id' => $this->zone->id, 'reference' => 'CAP-M', 'type' => 'TEMPERATURE', 'unite' => '°C', 'etat' => 'ACTIF']);

        $this->postJson("/api/capteurs/{$capteur->id}/mesures", ['valeur' => 24.5])
            ->assertCreated()->assertJsonPath('data.source', 'manuelle');

        $this->getJson("/api/capteurs/{$capteur->id}/mesures?periode=24h")
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('stats.max', 24.5);
    }

    public function test_sensors_of_other_users_are_not_accessible(): void
    {
        $foreignZone = ZoneIrrigation::factory()->create();
        $capteur = Capteur::create(['zone_id' => $foreignZone->id, 'reference' => 'X-1', 'type' => 'DEBIT', 'unite' => 'L/min', 'etat' => 'ACTIF']);

        $this->getJson("/api/capteurs/{$capteur->id}")->assertForbidden();
        $this->getJson("/api/capteurs/{$capteur->id}/mesures")->assertForbidden();
        $this->postJson('/api/capteurs', ['zone_id' => $foreignZone->id, 'reference' => 'X-2', 'type' => 'DEBIT', 'etat' => 'ACTIF'])
            ->assertJsonValidationErrors('zone_id');
    }
}
