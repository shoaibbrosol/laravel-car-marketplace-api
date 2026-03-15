<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Categories;

use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\v1\Categories\StoreRequest;
use App\Actions\Admin\v1\Categories\CreateCategoryAction;
use App\Http\Resources\Admin\v1\Categories\CategoryResource;

final readonly class StoreController
{
    public function __construct(
        private CreateCategoryAction $createCategory,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $category = $this->createCategory->handle(
            payload: $request->payload(),
        );

        activity()
                ->performedOn($category)
                ->causedBy(auth()->user())
                ->useLog('category_created')
                ->withProperties(['method' => 'category_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created category ' . $category->name);
        if (! $category) {
            return new MessageResponse(
                message: __('category.v1.create.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return response()->json([
            'message' => __('category.v1.create.success'),
            'data' => new CategoryResource($category->loadMissing(['subCategories', 'department'])),
        ]);

        /* return new MessageResponse(
            message: __('category.v1.create.success'),
            status: Response::HTTP_CREATED,
        ); */
    }
}
