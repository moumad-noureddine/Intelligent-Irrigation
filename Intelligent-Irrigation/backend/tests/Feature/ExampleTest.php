<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_url_describes_the_api(): void
    {
        $this->getJson('/')->assertOk()->assertJsonPath('application', config('app.name'));
    }

    public function test_health_endpoint_reports_database_status(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'database' => 'ok']);
    }
}
