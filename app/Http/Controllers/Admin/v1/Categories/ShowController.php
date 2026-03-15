<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Categories;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\UnauthorizedException;
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Categories\CategoryResource;

final class ShowController
{
    public function __invoke(Request $request, string $ulid): JsonResponse
    {
        $category = QueryBuilder::for(Category::class)
                ->allowedIncludes(['subcategories'])
                ->select('id', 'name', 'slug', 'description', 'department_id')
                ->where('id', $ulid)
                ->firstOrFail();

        if (!Gate::allows('view', $category)) {
            throw new UnauthorizedException(
                message: __('category.v1.show.failure'),
                code: Response::HTTP_FORBIDDEN,
            );
        }

        return new HttpJsonResponse(
            data: new CategoryResource(
                resource: $category
            ),
            status: Response::HTTP_OK,
            headers: [
                'Cache-Control' => 'public, max-age=3600',
                'Content-Type' => 'application/json',
            ]
        );
    }
}
