<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Admin\v1\Brands;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BrandIndexTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function testIndexReturnsPaginatedBrands(): void
    {
        // Create a user with the necessary permissions
        $user = User::factory()->create();
        $user->givePermissionTo('brands.view_any');
        
        // Create some test brands
        Brand::factory()->count(15)->create();
        
        // Authenticate the user
        Sanctum::actingAs($user, ['*']);
        
        // Make the request
        $response = $this->getJson('/api/admin/v1/brands');
        
        // Assert the response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'attributes' => [
                            'name',
                            'display_name',
                            'slug',
                            'is_active',
                            'is_featured',
                        ],
                        'links' => [
                            'self',
                        ],
                    ],
                ],
                'links' => [
                    'first',
                    'last',
                    'prev',
                    'next',
                ],
                'meta' => [
                    'current_page',
                    'from',
                    'last_page',
                    'path',
                    'per_page',
                    'to',
                    'total',
                ],
            ]);
    }

    public function testIndexRequiresAuthentication(): void
    {
        $response = $this->getJson('/api/admin/v1/brands');
        $response->assertStatus(401);
    }

    public function testIndexRequiresPermission(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->getJson('/api/admin/v1/brands');
        $response->assertStatus(403);
    }
}
