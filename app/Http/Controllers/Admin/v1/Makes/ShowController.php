<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Http\Resources\Admin\v1\Makes\MakeResource;
use App\Models\Make;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse as HttpJsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class ShowController
{
    public function __invoke(Request $request, Make $make): HttpJsonResponse
    {
        $makeData =  QueryBuilder::for(Make::query()->whereKey($make->getKey()))
                ->allowedIncludes(['subCategories', 'models', 'medias'])
                ->with(['media', 'medias'])
                ->select($request->filled('fields') ? explode(',', (string) $request->get('fields')) : ['*'])
                ->firstOrFail();

        return new HttpJsonResponse(
            data: new MakeResource(resource: $makeData),
            status: Response::HTTP_OK,
            headers: [
                'Cache-Control' => 'public, max-age=3600',
                'Content-Type' => 'application/json',
            ]
        );
    }
}
