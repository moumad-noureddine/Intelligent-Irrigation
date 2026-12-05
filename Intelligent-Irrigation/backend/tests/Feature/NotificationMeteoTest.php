<?php

namespace Tests\Feature;

use App\Contracts\IServiceMeteo;
use App\Models\Capteur;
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

class NotificationMeteoTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Parcelle $parcelle;

    private ZoneIrrigation $zone;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->parcelle = Parcelle::factory()->for($this->user, 'proprietaire')->create(['latitude' => 30.21, 'longitude' => -9.37]);
        $this->zone = ZoneIrrigation::factory()->for($this->parcelle)->create();
        Sanctum::actingAs($this->user);
    }

    /** Replace the weather provider by a fake with a fixed rain probability. */
    private function fakeMeteo(float $probabilite): void
    {
        $this->app->instance(IServiceMeteo::class, new class($probabilite) implements IServiceMeteo
        {
            public function __construct(private float $p) {}

            public function obtenirPrevisions(float $latitude, float $longitude): array
            {
                return collect(range(0, 23, 3))->map(fn ($h) => [
                    'date' => now()->startOfHour()->addHours($h), 'temperature' => 20.0, 'humidite_air' => 60.0,
                    'probabilite_pluie' => $this->p, 'precipitation_mm' => $this->p > 50 ? 4.0 : 0.0,
                ])->all();
            }

            public function source(): string
            {
                return 'test';
            }
        });
    }

    private function zoneSeche(): Electrovanne
    {
        $this->parcelle->seuils()->create(['grandeur' => 'HUMIDITE_SOL', 'valeur_min' => 30, 'valeur_max' => 70]);
        $capteur = Capteur::create(['zone_id' => $this->zone->id, 'reference' => 'C1', 'type' => 'HUMIDITE_SOL', 'unite' => '%', 'etat' => 'ACTIF']);
        $capteur->mesures()->create(['valeur' => 20, 'horodatage' => now(), 'source' => 'simulation']);

        return Electrovanne::create(['zone_id' => $this->zone->id, 'reference' => 'V1', 'debit_nominal' => 20]);
    }

    public function test_threshold_alert_creates_an_in_app_notification(): void
    {
        $this->parcelle->seuils()->create(['grandeur' => 'HUMIDITE_SOL', 'valeur_min' => 30, 'valeur_max' => 70]);
        $capteur = Capteur::create(['zone_id' => $this->zone->id, 'reference' => 'C1', 'type' => 'HUMIDITE_SOL', 'unite' => '%', 'etat' => 'ACTIF']);

        $this->postJson("/api/capteurs/{$capteur->id}/mesures", ['valeur' => 12])->assertCreated();

        $this->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonPath('non_lues', 1)
            ->assertJsonPath('data.0.canal', 'PUSH')
            ->assertJsonPath('data.0.envoyee', true)
            ->assertJsonPath('data.0.alerte.gravite', 'CRITIQUE');

        $id = $this->getJson('/api/notifications')->json('data.0.id');
        $this->patchJson("/api/notifications/{$id}/lue")->assertOk()->assertJsonPath('data.lue', true);
        $this->getJson('/api/notifications')->assertJsonPath('non_lues', 0);
    }

    public function test_weather_endpoint_returns_forecasts_and_summary(): void
    {
        $this->fakeMeteo(80);

        $this->getJson("/api/parcelles/{$this->parcelle->id}/meteo")
            ->assertOk()
            ->assertJsonCount(8, 'data')
            ->assertJsonPath('resume.irrigation_reportee', true)
            ->assertJsonPath('resume.source', 'test');

        $this->assertDatabaseCount('previsions_meteo', 8);
    }

    public function test_default_simulated_weather_provider_works_offline(): void
    {
        $this->getJson("/api/parcelles/{$this->parcelle->id}/meteo")
            ->assertOk()
            ->assertJsonPath('resume.source', 'simulation');
    }

    public function test_automatic_irrigation_is_postponed_when_rain_is_expected(): void
    {
        $vanne = $this->zoneSeche();

        $this->fakeMeteo(85);
        $this->assertSame(0, app(MoteurIrrigation::class)->irrigationAutomatique());

        $this->fakeMeteo(5);
        $this->parcelle->previsionsMeteo()->delete();
        $this->assertSame(1, app(MoteurIrrigation::class)->irrigationAutomatique());
        $this->assertSame('OUVERTE', $vanne->fresh()->etat->value);
    }

    public function test_completed_automatic_session_and_upcoming_schedule_notify_the_owner(): void
    {
        $this->fakeMeteo(0);
        $vanne = $this->zoneSeche();
        Carbon::setTestNow('2026-11-23 05:10:00');
        $moteur = app(MoteurIrrigation::class);

        $p = Programmation::create(['zone_id' => $this->zone->id, 'nom' => 'Matin', 'recurrence' => 'hebdomadaire', 'jours_semaine' => [1],
            'date_debut' => '2026-11-01', 'heure_debut' => '06:00', 'duree_minutes' => 30, 'actif' => true]);
        $p->electrovannes()->sync([$vanne->id]);

        $this->assertSame(1, $moteur->rappelerProgrammations(now()));
        $this->assertSame(0, $moteur->rappelerProgrammations(now())); // once per occurrence

        $moteur->irrigationAutomatique();
        Carbon::setTestNow('2026-11-23 05:45:00');
        $moteur->terminerSessionsEchues(now());

        $types = $this->getJson('/api/notifications')->json('data.*.alerte.type');
        $this->assertContains('IRRIGATION_PROGRAMMEE', $types);
        $this->assertContains('IRRIGATION_TERMINEE', $types);
        Carbon::setTestNow();
    }

    public function test_statistics_and_profile(): void
    {
        $vanne = Electrovanne::create(['zone_id' => $this->zone->id, 'reference' => 'V9', 'debit_nominal' => 10]);
        $vanne->sessions()->create(['debut' => now()->subDay(), 'fin' => now()->subDay()->addHour(), 'volume_eau_litres' => 600, 'mode' => 'MANUEL', 'statut' => 'TERMINEE']);

        $this->getJson('/api/statistiques?jours=7')
            ->assertOk()
            ->assertJsonCount(7, 'serie')
            ->assertJsonPath('totaux.volume', 600)
            ->assertJsonPath('par_parcelle.0.volume', 600)
            ->assertJsonPath('par_mode.0.mode', 'MANUEL');

        $this->putJson('/api/auth/profile', ['nom' => 'Nouveau', 'prenom' => 'Nom', 'email' => 'new@example.com'])
            ->assertOk()->assertJsonPath('data.nom_complet', 'Nom Nouveau');
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);
        $token = $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Secret123'])->json('token');
        $this->app['auth']->forgetGuards();

        $this->withToken($token)->putJson('/api/auth/password', ['mot_de_passe_actuel' => 'wrong', 'password' => 'Nouveau123', 'password_confirmation' => 'Nouveau123'])
            ->assertJsonValidationErrors('mot_de_passe_actuel');
        $this->withToken($token)->putJson('/api/auth/password', ['mot_de_passe_actuel' => 'Secret123', 'password' => 'Nouveau123', 'password_confirmation' => 'Nouveau123'])
            ->assertOk();
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'Nouveau123'])->assertOk();
    }
}
