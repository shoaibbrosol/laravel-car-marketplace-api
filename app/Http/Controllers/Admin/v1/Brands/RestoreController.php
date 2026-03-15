<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Brands\RestoreRequest;
use App\Http\Resources\Admin\v1\Brands\BrandResource;

final readonly class RestoreController
{
    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $restoredBrands = [];

        foreach ($request->brand_id as $id) {
            $brand = Brand::withTrashed()
                ->findOrFail($id);

            DB::transaction(function () use (&$restoredBrands, $brand) {
                $brand->restore();
                $relations = $brand->getAutoDeleteRelations();
                RestoreHelper::cascadeRestore($brand, $relations);

                $restoredBrands[] = $brand->fresh()->load(['subCategories']); // get updated model
            });
        }
        
        return response()->json([
            'message' => 'Brand(s) and related models restored successfully.',
            'data' => BrandResource::collection(collect($restoredBrands)),
        ]);
    }
}
