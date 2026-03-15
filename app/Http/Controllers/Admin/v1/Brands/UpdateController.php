<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Models\Brand;
use App\Actions\Admin\v1\Brands\UpdateBrandAction;
use App\Http\Requests\Admin\v1\Brands\UpdateRequest;
use App\Http\Resources\Admin\v1\Brands\BrandResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class UpdateController
{
    public function __construct(
        private readonly UpdateBrandAction $updateBrand,
    ) {}

    public function __invoke(UpdateRequest $request, Brand $brand): JsonResponse
    {
        $updated = $this->updateBrand->handle(
            brand: $brand,
            payload: $request->payload(),
        );

        if (! $updated) {
            return response()->json([
                'message' => __('brand.v1.create.failure'),
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Sync subcategories if provided
        if ($request->has('sub_category_ids')) {
            $brand->subCategories()->sync($request->input('sub_category_ids'));
        }

        return response()->json([
            'message' => __('brand.v1.update.success'),
            'data' => new BrandResource($brand->loadMissing(['subCategories'])),
        ],Response::HTTP_OK);
    }

}