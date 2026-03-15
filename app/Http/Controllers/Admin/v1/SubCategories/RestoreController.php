<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\SubCategories\RestoreSubCatRequest;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;

final readonly class RestoreController
{
    public function __invoke(RestoreSubCatRequest $request): JsonResponse
    {
        $restoredCategories = [];

        foreach ($request->subcat_id as $id) {
            $subCategory = SubCategory::withTrashed()
                ->findOrFail($id);

            DB::transaction(function () use (&$restoredCategories, $subCategory) {
                $subCategory->restore();
                $relations = $subCategory->getAutoDeleteRelations();
                RestoreHelper::cascadeRestore($subCategory, $relations);

                $restoredCategories[] = $subCategory->fresh()->load(['category']); 

                activity()
                    ->performedOn($subCategory)
                    ->causedBy(auth()->user())
                    ->useLog('sub_category_restore')
                    ->withProperties(['method' => 'sub_category_restore', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has restored the subcategory ' . $subCategory->name);
            });
        }
        
        return response()->json([
            'message' => 'Sub Category(s) and related models restored successfully.',
            'data' => SubCategoryResource::collection(collect($restoredCategories)),
        ]);
    }
}
