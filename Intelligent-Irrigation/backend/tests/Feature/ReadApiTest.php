<?php

namespace Tests\Feature;

use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_parcelles_are_listed_with_counts(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->getJson('/api/parcelles')
            ->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonStructure(['data' => [['id', 'nom', 'superficie', 'statut', 'zones_count', 'cultures_count']]]);
    }

    public function test_parcelle_detail_includes_zones_and_cultures(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->getJson('/api/parcelles/1')
            ->assertOk()
            ->assertJsonPath('data.nom', 'Serres Tomates Biougra')
            ->assertJsonCount(2, 'data.zones');
    }

    public function test_unknown_parcelle_returns_404(): void
    {
        $this->getJson('/api/parcelles/999')->assertNotFound();
    }
}
