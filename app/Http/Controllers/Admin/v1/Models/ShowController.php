<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Http\Resources\Admin\v1\Models\ModelResource;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse as HttpJsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class ShowController
{
    public function __invoke(Request $request, string $id): HttpJsonResponse
    {

        $model = QueryBuilder::for(VehicleModel::class)
            ->allowedIncludes(['variants', 'make', 'subCategories', 'medias'])
            ->select($request->filled('fields') ? explode(',', (string) $request->get('fields')) : ['*'])
            ->where('id', $id)
            ->firstOrFail();

        return new HttpJsonResponse(
            data: new ModelResource(resource: $model),
            status: Response::HTTP_OK,
            headers: [
                'Cache-Control' => 'public, max-age=3600',
                'Content-Type' => 'application/json',
            ],
        );
    }
}
