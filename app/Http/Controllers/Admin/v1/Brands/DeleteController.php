<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Models\Brand;
use App\Actions\Admin\v1\Brands\DeleteBrandAction;
use App\Http\Requests\Admin\v1\Brands\DeleteRequest;
use App\Http\Resources\Admin\v1\Brands\BrandResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Enums\Admin\v1\CacheKey;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __construct(
        private readonly DeleteBrandAction $deleteBrand,
    ) {}

    /**
     * Handle brand deletion (single or multiple)
     */
    public function __invoke(DeleteRequest $request, ?Brand $brand = null): JsonResponse
    {
        if ($request->has('brand_id')) {
            // Handle multiple deletions
            $brandIds = (array) $request->input('brand_id');
            
            $deletedBrands = DB::transaction(function () use ($brandIds) {
                $brands = Brand::whereIn('id', $brandIds)->get();
                
                foreach ($brands as $brand) {
                    //Cache::forget(CacheKey::Brand->value . '_' . $brand->ulid);
                    $this->deleteBrand->handle($brand);
                }
                
                return $brands;
            });

            // Fetch soft-deleted brands to include deleted_at
            $deletedBrands = Brand::withTrashed()
                ->with(['subCategories'])
                ->whereIn('id', $brandIds)
                ->get();

            return response()->json([
                'message' => __('brand.v1.delete.multiple_success', ['count' => count($deletedBrands)]),
                'data' => BrandResource::collection($deletedBrands),
            ], Response::HTTP_OK);
        }
        
        // Handle single deletion
        if (!$brand) {
            return response()->json([
                'message' => __('brand.v1.delete.failure'),
            ], Response::HTTP_BAD_REQUEST);
        }
        
        //Cache::forget(CacheKey::Brand->value . '_' . $brand->ulid);
        
        $deleted = $this->deleteBrand->handle($brand);
        
        if (!$deleted) {
            return response()->json([
                'message' => __('brand.v1.delete.failure'),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        
        $deletedBrand = Brand::withTrashed()
            ->with(['subCategories'])
            ->findOrFail($brand->id);

        return response()->json([
            'message' => __('brand.v1.delete.success'),
            'data' => new BrandResource($deletedBrand),
        ], Response::HTTP_OK);
    }
}
