<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Categories;

use App\Actions\Admin\v1\Categories\UpdateCategoryActiveAction;
use App\Actions\Admin\v1\Categories\UpdateCategoryDefaultAction;
use App\Http\Requests\Admin\v1\Categories\PatchActiveDefaultRequest;
use App\Models\Category;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateCategoryActiveAction $updateActiveAction,
        private UpdateCategoryDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        $validated = $request->validated();
        $categoryIds = $validated['category_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($categoryIds as $categoryId) {
            $category = Category::findOrFail($categoryId);

            switch ($action) {
                case 'active':
                    $success = $this->updateActiveAction->execute($category, true);
                    break;
                case 'in-active':
                    $success = $this->updateActiveAction->execute($category, false);
                    break;
                case 'default':
                    $success = $this->updateDefaultAction->execute($category, true);
                    break;
                case 'not-default':
                    $success = $this->updateDefaultAction->execute($category, false);
                    break;
            }

            if (!$success) {
                break;
            }
        }

        activity()
                ->performedOn($category)
                ->causedBy(auth()->user())
                ->useLog('category_updated')
                ->withProperties(['method' => 'category_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated the category status of ' . $category->name . ' to ' . $action);
        if (!$success) {
            return new MessageResponse(
                message: __('category.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('category.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
