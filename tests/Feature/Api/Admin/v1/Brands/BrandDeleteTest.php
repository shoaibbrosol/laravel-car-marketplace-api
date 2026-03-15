<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Admin\v1\Brands;

use App\Models\Brand;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BrandDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function testDeleteBrand(): void
    {
        // Create a user with the necessary permissions
        $user = User::factory()->create();
        $user->givePermissionTo('brands.delete');
        
        // Create a brand with subcategories
        $brand = Brand::factory()
            ->has(SubCategory::factory()->count(2))
            ->create();
        
        $subCategoryIds = $brand->subCategories->pluck('id')->toArray();
        
        // Authenticate the user
        Sanctum::actingAs($user, ['*']);
        
        // Make the request
        $response = $this->deleteJson("/api/admin/v1/brands/{$brand->ulid}");
        
        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'message' => __('brand.v1.delete.success'),
            ]);
        
        // Assert the brand was soft deleted
        $this->assertSoftDeleted('brands', [
            'id' => $brand->id,
        ]);
        
        // Assert the pivot table relationships were deleted
        foreach ($subCategoryIds as $subCategoryId) {
            $this->assertDatabaseMissing('brand_sub_categories', [
                'brand_id' => $brand->id,
                'sub_category_id' => $subCategoryId,
            ]);
        }
    }

    public function testCannotDeleteDefaultBrand(): void
    {
        // Create a user with the necessary permissions
        $user = User::factory()->create();
        $user->givePermissionTo('brands.delete');
        
        // Create a default brand
        $brand = Brand::factory()->create([
            'is_default' => true,
        ]);
        
        // Authenticate the user
        Sanctum::actingAs($user, ['*']);
        
        // Make the request
        $response = $this->deleteJson("/api/admin/v1/brands/{$brand->ulid}");
        
        // Assert the response
        $response->assertStatus(403);
        
        // Assert the brand was not deleted
        $this->assertDatabaseHas('brands', [
            'id' => $brand->id,
            'deleted_at' => null,
        ]);
    }

    public function testDeleteRequiresAuthentication(): void
    {
        $brand = Brand::factory()->create();
        $response = $this->deleteJson("/api/admin/v1/brands/{$brand->ulid}");
        $response->assertStatus(401);
    }

    public function testDeleteRequiresPermission(): void
    {
        $user = User::factory()->create();
        $brand = Brand::factory()->create();
        
        Sanctum::actingAs($user, ['*']);
        
        $response = $this->deleteJson("/api/admin/v1/brands/{$brand->ulid}");
        $response->assertStatus(403);
    }
}
