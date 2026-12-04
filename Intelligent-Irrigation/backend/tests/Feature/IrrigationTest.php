<?php

namespace Tests\Feature;

use App\Models\Electrovanne;
use App\Models\Parcelle;
use App\Models\Programmation;
use App\Models\User;
use App\Models\ZoneIrrigation;
use App\Services\MoteurIrrigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IrrigationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private ZoneIrrigation $zone;

    private Electrovanne $vanne;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->zone = ZoneIrrigation::factory()->for(Parcelle::factory()->for($this->user, 'proprietaire'))->create();
        $this->vanne = Electrovanne::create(['zone_id' => $this->zone->id, 'reference' => 'EV-1', 'debit_nominal' => 30, 'etat' => 'FERMEE']);
        Sanctum::actingAs($this->user);
    }

    private function programme(array $override = []): array
    {
        return [
            'zone_id' => $this->zone->id, 'nom' => 'Matin', 'recurrence' => 'hebdomadaire', 'jours_semaine' => [1, 3, 5],
            'date_debut' => now()->toDateString(), 'heure_debut' => '06:00', 'duree_minutes' => 45,
            'electrovanne_ids' => [$this->vanne->id], ...$override,
        ];
    }

    public function test_create_update_and_cancel_a_schedule(): void
    {
        $id = $this->postJson('/api/programmations', $this->programme())
            ->assertCreated()
            ->assertJsonPath('data.heure_fin', '06:45')
            ->assertJsonPath('data.volume_estime_litres', 1350)
            ->json('data.id');

        $this->putJson("/api/programmations/{$id}", $this->programme(['duree_minutes' => 60]))->assertOk()->assertJsonPath('data.duree_minutes', 60);
        $this->patchJson("/api/programmations/{$id}/annuler")->assertOk()->assertJsonPath('data.actif', false)->assertJsonPath('data.prochaine_execution', null);
        $this->getJson('/api/programmations?statut=annulees')->assertJsonCount(1, 'data');
    }

    public function test_schedule_validation_and_overlap_rule(): void
    {
        $this->postJson('/api/programmations', $this->programme())->assertCreated();

        // 06:30 on Monday overlaps 06:00–06:45
        $this->postJson('/api/programmations', $this->programme(['heure_debut' => '06:30', 'jours_semaine' => [1]]))
            ->assertUnprocessable()->assertJsonValidationErrors('heure_debut');
        // same time, other days: accepted
        $this->postJson('/api/programmations', $this->programme(['jours_semaine' => [2, 4]]))->assertCreated();

        $foreignValve = Electrovanne::create(['zone_id' => ZoneIrrigation::factory()->create()->id, 'reference' => 'EV-X', 'debit_nominal' => 10]);
        $this->postJson('/api/programmations', $this->programme(['heure_debut' => '20:00', 'electrovanne_ids' => [$foreignValve->id], 'jours_semaine' => []]))
            ->assertUnprocessable()->assertJsonValidationErrors(['electrovanne_ids.0', 'jours_semaine']);
        $this->postJson('/api/programmations', $this->programme(['recurrence' => 'unique', 'date_debut' => now()->subDay()->toDateString()]))
            ->assertJsonValidationErrors('date_debut');
    }

    public function test_next_execution_is_computed(): void
    {
        Carbon::setTestNow('2026-11-23 07:00:00'); // Monday
        $p = new Programmation(['recurrence' => 'hebdomadaire', 'jours_semaine' => [1, 3], 'date_debut' => '2026-11-01', 'heure_debut' => '06:00', 'duree_minutes' => 30, 'actif' => true]);
        $this->assertSame('2026-11-25 06:00:00', $p->prochaineExecution()->toDateTimeString()); // Wednesday

        $u = new Programmation(['recurrence' => 'unique', 'date_debut' => '2026-11-23', 'heure_debut' => '06:00', 'duree_minutes' => 30, 'actif' => true]);
        $this->assertNull($u->prochaineExecution()); // already passed
        Carbon::setTestNow();
    }

    public function test_manual_valve_command_opens_and_closes_with_computed_volume(): void
    {
        $this->freezeTime();
        $sessionId = $this->postJson("/api/electrovannes/{$this->vanne->id}/ouvrir", ['duree_minutes' => 20])
            ->assertCreated()->assertJsonPath('data.mode', 'MANUEL')
            ->json('data.id');
        $this->assertSame('OUVERTE', $this->vanne->fresh()->etat->value);

        // a second start is refused
        $this->postJson("/api/electrovannes/{$this->vanne->id}/ouvrir")->assertUnprocessable();

        $this->travel(10)->minutes();
        $this->postJson("/api/electrovannes/{$this->vanne->id}/fermer")
            ->assertOk()->assertJsonPath('data.statut', 'TERMINEE')->assertJsonPath('data.volume_eau_litres', 300);

        $this->assertSame('FERMEE', $this->vanne->fresh()->etat->value);
        $this->postJson("/api/sessions/{$sessionId}/terminer")->assertUnprocessable(); // already closed
    }

    public function test_record_past_operation_and_history_filters(): void
    {
        $this->postJson('/api/sessions', [
            'electrovanne_id' => $this->vanne->id, 'debut' => now()->subHours(3)->toDateTimeString(), 'fin' => now()->subHours(2)->toDateTimeString(),
        ])->assertCreated()->assertJsonPath('data.volume_eau_litres', 1800)->assertJsonPath('data.mode', 'MANUEL');

        $this->postJson('/api/sessions', [
            'electrovanne_id' => $this->vanne->id, 'debut' => now()->subHour()->toDateTimeString(), 'fin' => now()->subHours(2)->toDateTimeString(),
        ])->assertJsonValidationErrors('fin');

        $this->getJson('/api/sessions?statut=TERMINEE')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('totaux.volume_litres', 1800);
    }

    public function test_engine_runs_due_schedules_and_closes_elapsed_sessions(): void
    {
        Carbon::setTestNow('2026-11-23 06:10:00'); // Monday
        $p = Programmation::create(['zone_id' => $this->zone->id, 'nom' => 'Matin', 'recurrence' => 'hebdomadaire', 'jours_semaine' => [1],
            'date_debut' => '2026-11-01', 'heure_debut' => '06:00', 'duree_minutes' => 30, 'actif' => true]);
        $p->electrovannes()->sync([$this->vanne->id]);
        $moteur = app(MoteurIrrigation::class);

        $this->assertSame(1, $moteur->executerCycle()['programmees']);
        $this->assertSame(0, $moteur->executerCycle()['programmees']); // not twice

        Carbon::setTestNow('2026-11-23 06:31:00');
        $this->assertSame(1, $moteur->executerCycle()['terminees']);
        $session = $this->vanne->sessions()->first();
        $this->assertSame('TERMINEE', $session->statut->value);
        $this->assertSame(600.0, $session->volume_eau_litres); // 20 remaining minutes x 30 L/min
        Carbon::setTestNow();
    }

    public function test_alerts_can_be_acknowledged_and_dashboard_aggregates(): void
    {
        $alerte = $this->zone->parcelle->alertes()->create(['type' => 'SEUIL_DEPASSE', 'gravite' => 'CRITIQUE', 'message' => 'Test']);

        $this->getJson('/api/dashboard')->assertOk()
            ->assertJsonPath('compteurs.parcelles', 1)
            ->assertJsonPath('compteurs.alertes_non_acquittees', 1)
            ->assertJsonCount(14, 'consommation.serie');

        $this->patchJson("/api/alertes/{$alerte->id}/acquitter")->assertOk()->assertJsonPath('data.acquittee', true);
        $this->getJson('/api/alertes?acquittee=0')->assertJsonCount(0, 'data');
    }
}
