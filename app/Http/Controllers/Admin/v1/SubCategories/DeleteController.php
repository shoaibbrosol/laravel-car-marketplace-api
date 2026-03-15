<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\SubCategories\DeleteSubCatRequest;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;

final class DeleteController extends Controller
{
    public function __invoke(DeleteSubCatRequest $request) : JsonResponse
    {
        $subCatIds = (array) $request->subcat_id;

        $deletedSubCat = DB::transaction(function () use ($subCatIds) {

            $subCats = SubCategory::whereIn('id', $subCatIds)->get();

            foreach ($subCats as $subCat) {
                $subCat->delete(); // Observer handles related models
                activity()
                    ->performedOn($subCat)
                    ->causedBy(auth()->user())
                    ->useLog('sub_category_deleted')
                    ->withProperties(['method' => 'sub_category_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the subcategory ' . $subCat->name);
            }
        });

        // Now fetch soft-deleted SubCategory to include deleted_at
        $deletedSubCat = SubCategory::withTrashed()
            ->with(['category'])
            ->whereIn('id', $subCatIds)
            ->get();

        return response()->json([
            'message' => 'Sub Category(s) and related models soft deleted successfully.',
            'data' => SubCategoryResource::collection($deletedSubCat),
        ]);
    }
}
