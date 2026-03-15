<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Actions\Admin\v1\SubCategories\CreateSubCategoryAction;
use App\Http\Requests\Admin\v1\SubCategories\StoreRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;

final readonly class StoreController
{
    public function __construct(
        private CreateSubCategoryAction $createSubCategory,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        try {
            $payload = $request->payload();
            $subCategory = $this->createSubCategory->execute($payload);

            return response()->json([
                'message' => __('sub-category.v1.create.success'),
                'data' => new SubCategoryResource($subCategory->loadMissing(['category'])),
            ]);

            /* return new MessageResponse(
                message: __('sub-category.v1.create.success'),
                status: Response::HTTP_CREATED,
            ); */
        } catch (\Throwable $e) {
            return new MessageResponse(
                message: 'Failed to create sub-category: ' . $e->getMessage(),
                status: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
