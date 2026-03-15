<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedInclude;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Brands\BrandResource;
use App\Enums\Admin\v1\CacheKey;

final class ShowController extends Controller
{
    public function __invoke(Request $request, Brand $brand): BrandResource
    {
        $brand->load(['subCategories']); // eager load roles and permissions
        return new BrandResource($brand);
    }
}
