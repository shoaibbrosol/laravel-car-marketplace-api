<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Admin\v1\Brands;

use App\Enums\Admin\v1\BrandStatus;
use App\Models\Brand;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BrandUpdateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function testUpdateBrand(): void
    {
        // Create a user with the necessary permissions
        $user = User::factory()->create();
        $user->givePermissionTo('brands.update');
        
        // Create a brand to update
        $brand = Brand::factory()->create();
        
        // Create some subcategories to associate with the brand
        $subCategories = SubCategory::factory()->count(2)->create();
        
        // Updated brand data
        $updateData = [
            'name' => 'Updated Brand Name',
            'display_name' => 'Updated Display Name',
            'description' => 'Updated description',
            'meta_title' => 'Updated Meta Title',
            'status' => BrandStatus::INACTIVE->value,
            'is_active' => false,
            'is_featured' => true,
            'sort_order' => 99,
            'sub_category_ids' => $subCategories->pluck('id')->toArray(),
        ];
        
        // Authenticate the user
        Sanctum::actingAs($user, ['*']);
        
        // Make the request
        $response = $this->putJson("/api/admin/v1/brands/{$brand->ulid}", $updateData);
        
        // Assert the response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'type',
                    'attributes' => [
                        'name',
                        'display_name',
                        'description',
                        'is_active',
                        'is_featured',
                        'sort_order',
                    ],
                    'relationships' => [
                        'subcategories' => [
                            'data' => [
                                '*' => [
                                    'id',
                                    'type',
                                    'attributes',
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
        
        // Assert the brand was updated in the database
        $this->assertDatabaseHas('brands', [
            'id' => $brand->id,
            'name' => $updateData['name'],
            'display_name' => $updateData['display_name'],
            'is_active' => $updateData['is_active'],
            'is_featured' => $updateData['is_featured'],
            'sort_order' => $updateData['sort_order'],
        ]);
        
        // Assert the subcategories were updated
        $brand->refresh();
        $this->assertCount(
            count($updateData['sub_category_ids']),
            $brand->subCategories
        );
    }

    public function testUpdateValidatesUniqueName(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('brands.update');
        
        // Create two brands
        $brand1 = Brand::factory()->create();
        $brand2 = Brand::factory()->create();
        
        // Try to update brand2 with brand1's name
        $updateData = [
            'name' => $brand1->name,
        ];
        
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->putJson("/api/admin/v1/brands/{$brand2->ulid}", $updateData);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateRequiresAuthentication(): void
    {
        $brand = Brand::factory()->create();
        $response = $this->putJson("/api/admin/v1/brands/{$brand->ulid}", []);
        $response->assertStatus(401);
    }

    public function testUpdateRequiresPermission(): void
    {
        $user = User::factory()->create();
        $brand = Brand::factory()->create();
        
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->putJson("/api/admin/v1/brands/{$brand->ulid}", []);
        $response->assertStatus(403);
    }
}
