<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Years;

use App\Models\Year;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $years = Year::query()
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('name', 'asc')
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        /* return new JsonResponse([
            'success' => true,
            'message' => 'Year list retrieved successfully.',
            'data' => $years,
        ]); */

        return new JsonResponse([
            'success' => true,
            'message' => 'Year list retrieved successfully.',
            'min' => '' . Year::min('name'),
            'max' => '' . Year::max('name'),
            'data' => $years,
        ]);
    }
}
