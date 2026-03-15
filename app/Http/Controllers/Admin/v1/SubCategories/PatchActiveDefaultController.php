<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Actions\Admin\v1\SubCategories\UpdateSubCategoryActiveAction;
use App\Actions\Admin\v1\SubCategories\UpdateSubCategoryDefaultAction;
use App\Http\Requests\Admin\v1\SubCategories\PatchActiveDefaultRequest;
use App\Models\SubCategory;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateSubCategoryActiveAction $updateActiveAction,
        private UpdateSubCategoryDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {

        $validated = $request->validated();
        $subCategoryIds = $validated['subcategory_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($subCategoryIds as $subCategoryId) {
            $subCategory = SubCategory::findOrFail($subCategoryId);

            switch ($action) {
                case 'active':
                    $success = $this->updateActiveAction->execute($subCategory, true);
                    break;
                case 'in-active':
                    $success = $this->updateActiveAction->execute($subCategory, false);
                    break;
                case 'default':
                    $success = $this->updateDefaultAction->execute($subCategory, true);
                    break;
                case 'not-default':
                    $success = $this->updateDefaultAction->execute($subCategory, false);
                    break;
            }

            if (!$success) {
                break;
            }
        }

        if (!$success) {
            return new MessageResponse(
                message: __('sub-category.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('sub-category.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
