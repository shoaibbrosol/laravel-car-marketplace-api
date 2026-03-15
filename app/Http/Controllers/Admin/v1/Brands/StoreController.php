<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Actions\Admin\v1\Brands\CreateBrandAction;
use App\Http\Requests\Admin\v1\Brands\StoreRequest;
use App\Http\Resources\Admin\v1\Brands\BrandResource;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class StoreController
{
    public function __construct(
        private readonly CreateBrandAction $createBrand,
    ) {}

    public function __invoke(StoreRequest $request): JsonResponse
    {
        $brand = $this->createBrand->handle(
            payload: $request->payload(),
        );

        if (! $brand) {
            return response()->json([
                'message' => __('brand.v1.create.failure'),
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Attach subcategories if provided
        if ($request->has('sub_category_ids')) {
            $brand->subCategories()->sync($request->input('sub_category_ids'));
        }

        return response()->json([
            'message' => __('brand.v1.create.success'),
            'data' => new BrandResource($brand->loadMissing(['subCategories'])),
        ], Response::HTTP_CREATED);
    }
}
