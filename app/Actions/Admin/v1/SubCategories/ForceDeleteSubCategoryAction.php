<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\SubCategories;

use App\Http\Payloads\Admin\v1\SubCategories\DeleteSubCategoryPayload;
use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;

final readonly class ForceDeleteSubCategoryAction
{
    /**
     * @return array<int>|null IDs of sub categories that were force deleted
     */
    public function handle(DeleteSubCategoryPayload $payload): ?array
    {
        $deleted = collect();

        foreach ((array) $payload->subcat_id as $id) {
            $subCategory = SubCategory::withTrashed()->find($id);

            if (!$subCategory) {
                continue;
            }

            DB::transaction(function () use ($subCategory, &$deleted, $id) {
                // Cascade force delete soft-deletable relations first if declared
                $relations = method_exists($subCategory, 'getAutoDeleteRelations')
                    ? $subCategory->getAutoDeleteRelations()
                    : [];

                foreach ($relations as $relation) {
                    if (method_exists($subCategory, $relation)) {
                        $relatedQuery = $subCategory->{$relation}()->withTrashed();
                        $relatedQuery->get()->each(function ($relModel) {
                            if (method_exists($relModel, 'forceDelete')) {
                                $relModel->forceDelete();
                            }
                        });
                    }
                }

                // Finally force delete the SubCategory itself
                $subCategory->forceDelete();
                $deleted->push($id);

                activity()
                    ->performedOn($subCategory)
                    ->causedBy(auth()->user())
                    ->useLog('sub_category_force_deleted')
                    ->withProperties(['method' => 'sub_category_force_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has permanently deleted the subcategory ' . $subCategory->name);
                    
            });
        }

        if ($deleted->isEmpty()) {
            return null;
        }

        return $deleted->all();
    }
}
