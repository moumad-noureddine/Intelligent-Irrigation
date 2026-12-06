<?php

namespace Tests\Feature;

use App\Models\Electrovanne;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\ZoneIrrigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RapportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Parcelle $parcelle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->parcelle = Parcelle::factory()->for($this->user, 'proprietaire')->create(['nom' => 'Verger Test']);
        $vanne = Electrovanne::create(['zone_id' => ZoneIrrigation::factory()->for($this->parcelle)->create()->id, 'reference' => 'EV-R', 'debit_nominal' => 25]);
        $vanne->sessions()->create(['debut' => now()->subDays(2), 'fin' => now()->subDays(2)->addMinutes(40), 'volume_eau_litres' => 1000, 'mode' => 'PROGRAMME', 'statut' => 'TERMINEE']);
        Sanctum::actingAs($this->user);
    }

    private function generer(string $format): int
    {
        return $this->postJson('/api/rapports', [
            'periode_debut' => now()->subDays(7)->toDateString(), 'periode_fin' => now()->toDateString(),
            'format' => $format, 'parcelle_ids' => [$this->parcelle->id],
        ])->assertCreated()->assertJsonPath('data.parcelles.0.nom', 'Verger Test')->json('data.id');
    }

    public function test_csv_report_contains_the_sessions(): void
    {
        $id = $this->generer('CSV');
        $response = $this->get("/api/rapports/{$id}/telecharger")->assertOk();

        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Verger Test', $csv);
        $this->assertStringContainsString('EV-R', $csv);
        $this->assertStringContainsString('1000,00', $csv);
    }

    public function test_pdf_report_is_generated(): void
    {
        $id = $this->generer('PDF');
        $response = $this->get("/api/rapports/{$id}/telecharger")->assertOk();

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_report_validation_and_ownership(): void
    {
        $foreign = Parcelle::factory()->create();
        $this->postJson('/api/rapports', ['periode_debut' => now()->toDateString(), 'periode_fin' => now()->subDay()->toDateString(), 'format' => 'XLS', 'parcelle_ids' => [$foreign->id]])
            ->assertUnprocessable()->assertJsonValidationErrors(['periode_debut', 'format', 'parcelle_ids.0']);

        $id = $this->generer('CSV');
        $this->app['auth']->forgetGuards();
        Sanctum::actingAs(User::factory()->create());
        $this->get("/api/rapports/{$id}/telecharger")->assertForbidden();
    }
}
