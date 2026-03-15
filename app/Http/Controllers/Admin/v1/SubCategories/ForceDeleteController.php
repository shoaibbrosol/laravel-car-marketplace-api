<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\SubCategories\ForceDeleteSubCategoryAction;
use App\Http\Requests\Admin\v1\SubCategories\ForceDeleteSubCatRequest;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteSubCategoryAction $forceDeleteSubCategory,
    ) {}

    public function __invoke(ForceDeleteSubCatRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deleted = $this->forceDeleteSubCategory->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Sub Category(s) permanently deleted successfully.',
            'data'    => $deleted,
        ]);
    }
}
