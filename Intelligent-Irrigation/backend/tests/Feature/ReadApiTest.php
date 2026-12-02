<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReadApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoDataSeeder::class);
    }

    public function test_a_farmer_only_sees_his_own_parcelles(): void
    {
        Sanctum::actingAs(User::where('email', 'agriculteur@irrigation.test')->first());

        $this->getJson('/api/parcelles')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonMissing(['nom' => 'Serre Poivrons Aït Amira']);
    }

    public function test_access_to_another_farmers_parcelle_is_forbidden(): void
    {
        $fatima = User::where('email', 'fatima@irrigation.test')->first();
        Sanctum::actingAs(User::where('email', 'agriculteur@irrigation.test')->first());

        $this->getJson('/api/parcelles/'.$fatima->parcelles()->first()->id)->assertForbidden();
    }

    public function test_zones_and_cultures_are_scoped_to_the_owner(): void
    {
        Sanctum::actingAs(User::where('email', 'fatima@irrigation.test')->first());

        $this->getJson('/api/zones')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/cultures')->assertOk()->assertJsonCount(1, 'data');
    }
}
