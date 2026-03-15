<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banks;

use App\Models\Bank;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = Bank::query();

        // Filters
        $search = $request->input('filter.search') ?? $request->input('search');
        $isActive = $request->input('filter.is_active');
        $isProduction = $request->input('filter.is_production');

        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($isActive !== null && $isActive !== '') {
            $query->where('is_active', (bool) $isActive);
        }

        if ($isProduction !== null && $isProduction !== '') {
            $query->where('is_production', (bool) $isProduction);
        }

        // Sorting (default: latest)
        $query->orderByDesc('created_at');

        $perPage = (int) ($request->integer('per_page') ?: 15);
        $banks = $query->paginate($perPage);

        return response()->json([
            'message' => 'Banks list fetched successfully',
            'data' => $banks,
        ]);
    }
}
