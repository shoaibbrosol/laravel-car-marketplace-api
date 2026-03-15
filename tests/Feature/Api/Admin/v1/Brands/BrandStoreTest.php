<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Admin\v1\Brands;

use App\Enums\Admin\v1\BrandStatus;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BrandStoreTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function testStoreCreatesNewBrand(): void
    {
        // Create a user with the necessary permissions
        $user = User::factory()->create();
        $user->givePermissionTo('brands.create');
        
        // Create some subcategories to associate with the brand
        $subCategories = SubCategory::factory()->count(3)->create();
        
        // Brand data
        $brandData = [
            'name' => $this->faker->company,
            'display_name' => $this->faker->company,
            'description' => $this->faker->paragraph,
            'slug' => Str::slug($this->faker->unique()->word),
            'logo' => $this->faker->imageUrl(),
            'banner' => $this->faker->imageUrl(1200, 400),
            'meta_title' => $this->faker->sentence,
            'meta_description' => $this->faker->paragraph,
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'status' => BrandStatus::ACTIVE->value,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => $this->faker->numberBetween(0, 100),
            'sub_category_ids' => $subCategories->pluck('id')->toArray(),
        ];
        
        // Authenticate the user
        Sanctum::actingAs($user, ['*']);
        
        // Make the request
        $response = $this->postJson('/api/admin/v1/brands', $brandData);
        
        // Assert the response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'type',
                    'attributes' => [
                        'name',
                        'display_name',
                        'slug',
                        'is_active',
                        'is_featured',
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
        
        // Assert the brand was created in the database
        $this->assertDatabaseHas('brands', [
            'name' => $brandData['name'],
            'slug' => $brandData['slug'],
            'is_active' => $brandData['is_active'],
            'is_featured' => $brandData['is_featured'],
        ]);
        
        // Assert the subcategories were attached
        $brandId = $response->json('data.id');
        $this->assertCount(
            count($brandData['sub_category_ids']),
            \App\Models\Brand::find($brandId)->subCategories
        );
    }

    public function testStoreValidatesRequiredFields(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('brands.create');
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->postJson('/api/admin/v1/brands', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'display_name',
                'status',
            ]);
    }

    public function testStoreRequiresAuthentication(): void
    {
        $response = $this->postJson('/api/admin/v1/brands', []);
        $response->assertStatus(401);
    }

    public function testStoreRequiresPermission(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->postJson('/api/admin/v1/brands', []);
        $response->assertStatus(403);
    }
}
