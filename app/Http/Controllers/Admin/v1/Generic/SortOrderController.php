<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Generic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\v1\Generic\GetNextSortOrderRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class SortOrderController extends Controller
{
    public function __invoke(GetNextSortOrderRequest $request): JsonResponse
    {
        $tableName = $request->input('model_name');
        $id = $request->input('id');
        // Get sort orders
        $sortOrders = DB::table($tableName)
            ->where(function ($query) use ($id): void {
                $query->where('is_active', true)
                    ->orWhere('id', '=', $id);
            })
            ->pluck('sort_order')
            ->unique()
            ->sortDesc()
            ->values();
        if ($sortOrders->isEmpty()) {
            $sortOrders->push(0);
        } else {
            $sortOrders->push($sortOrders->max() + 1);
        }

        $list = $sortOrders
            ->sortDesc()
            ->values()
            ->map(fn($value) => [
                "label" => (string) $value,
                "value" => $value,
            ]);

        // Optional search filter (query params: filter[search] or search)
        $search = trim((string) ($request->input('filter.search') ?? $request->query('filter[search]', $request->query('search', ''))));
        if ('' !== $search) {
            $needle = mb_strtolower($search);
            $list = $list->filter(fn(array $item) => str_contains(mb_strtolower($item['label']), $needle))->values();
        }

        // Manual pagination without links
        $perPage     = 50;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $pagedItems = $list->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $total    = $list->count();
        $lastPage = (int) ceil($total / $perPage);

        return response()->json([
            "data"  => $pagedItems,
            "links" => [
                "next" => $currentPage < $lastPage ? $request->fullUrlWithQuery(['page' => $currentPage + 1]) : null,
                "prev" => $currentPage > 1 ? $request->fullUrlWithQuery(['page' => $currentPage - 1]) : null,
            ],
            "meta"  => [
                "current_page"   => $currentPage,
                "per_page"       => $perPage,
                "has_more_pages" => $currentPage < $lastPage,
                "last_page"      => $lastPage,
                "total"          => $total,
            ],
        ]);
    }
}
