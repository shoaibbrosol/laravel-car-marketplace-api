<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Actions\Admin\v1\SubCategories\UpdateSubCategoryAction;
use App\Http\Requests\Admin\v1\SubCategories\UpdateRequest;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\SubCategory;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateSubCategoryAction $updateSubCategory,
    ) {}

    public function __invoke(UpdateRequest $request, SubCategory $subCategory): Response | Responsable
    {
        // if (! Gate::allows('update', $subCategory)) {
        //     return new MessageResponse(
        //         message: __('sub-category.v1.update.failure'),
        //         status: Response::HTTP_FORBIDDEN,
        //     );
        // }

        $updatedSubCategory = $this->updateSubCategory->execute($subCategory, $request->payload());

        return response()->json([
            'message' => __('sub-category.v1.update.success'),
            'status' => true,
            'data' => new SubCategoryResource($updatedSubCategory)
        ]);

        // return new MessageResponse(
        //     message: __('sub-category.v1.update.success'),
        //     status: Response::HTTP_OK,
        // );
    }
}
