<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Modules;

use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ModuleSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user and authenticate
        $user = \App\Models\User::factory()->create();
        Sanctum::actingAs($user);
    }

    public function test_module_search_by_name(): void
    {
        // Create test modules
        Module::factory()->create([
            'name' => 'Test Module One',
            'description' => 'Description for test module one',
            'code' => 'test_one',
            'status' => 'active',
        ]);

        Module::factory()->create([
            'name' => 'Another Module',
            'description' => 'Different description',
            'code' => 'another',
            'status' => 'active',
        ]);

        // Test search by name
        $response = $this->getJson('/admin/v1/modules?filter[search]=Test');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'attributes' => [
                            'name',
                            'description',
                            'code',
                            'category',
                            'status'
                        ]
                    ]
                ],
                'links',
                'meta'
            ]);

        // Should only return the module with "Test" in the name
        $this->assertEquals(1, $response->json('meta.total'));
        $this->assertEquals('Test Module One', $response->json('data.0.attributes.name'));
    }

    public function test_module_search_by_description(): void
    {
        // Create test modules
        Module::factory()->create([
            'name' => 'Module One',
            'description' => 'Special description with keyword',
            'code' => 'module_one',
            'status' => 'active',
        ]);

        Module::factory()->create([
            'name' => 'Module Two',
            'description' => 'Regular description',
            'code' => 'module_two',
            'status' => 'active',
        ]);

        // Test search by description
        $response = $this->getJson('/admin/v1/modules?filter[search]=Special');

        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('meta.total'));
        $this->assertEquals('Module One', $response->json('data.0.attributes.name'));
    }

    public function test_module_search_by_code(): void
    {
        // Create test modules
        Module::factory()->create([
            'name' => 'Module One',
            'description' => 'Description one',
            'code' => 'UNIQUE_CODE',
            'status' => 'active',
        ]);

        Module::factory()->create([
            'name' => 'Module Two',
            'description' => 'Description two',
            'code' => 'DIFFERENT_CODE',
            'status' => 'active',
        ]);

        // Test search by code
        $response = $this->getJson('/admin/v1/modules?filter[search]=UNIQUE');

        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('meta.total'));
        $this->assertEquals('UNIQUE_CODE', $response->json('data.0.attributes.code'));
    }

    public function test_module_search_case_insensitive(): void
    {
        // Create test modules
        Module::factory()->create([
            'name' => 'Test Module',
            'description' => 'Test description',
            'code' => 'test_code',
            'status' => 'active',
        ]);

        // Test search with different case
        $response = $this->getJson('/admin/v1/modules?filter[search]=test');

        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('meta.total'));
    }

    public function test_module_search_no_results(): void
    {
        // Create test modules
        Module::factory()->create([
            'name' => 'Test Module',
            'description' => 'Test description',
            'code' => 'test_code',
            'status' => 'active',
        ]);

        // Test search with non-existent term
        $response = $this->getJson('/admin/v1/modules?filter[search]=nonexistent');

        $response->assertStatus(200);
        $this->assertEquals(0, $response->json('meta.total'));
        $this->assertEmpty($response->json('data'));
    }
}
