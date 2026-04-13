<?php

namespace Tests\Feature;

use App\Models\Example;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleModuleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_examples(): void
    {
        Example::factory()->count(2)->create();

        $response = $this->getJson('/api/examples');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
    }

    public function test_filters_by_name_query(): void
    {
        Example::factory()->create(['name' => 'alpha beta']);
        Example::factory()->create(['name' => 'gamma']);

        $response = $this->getJson('/api/examples?name=alpha');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $this->assertStringContainsString('alpha', $response->json('data.0.name'));
    }
}