<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Http\Requests\Admin\v1\Makes\StoreRequest;
use App\Http\Resources\Admin\v1\Makes\MakeResource;
use App\Models\Make;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Actions\Admin\v1\Makes\CreateMakeAction;

final readonly class StoreController
{
    public function __construct(
        private CreateMakeAction $createMake,
    ) {}

    public function __invoke(StoreRequest $request): JsonResponse
    {
        $make = $this->createMake->handle($request->validated());

        activity()
                ->performedOn($make)
                ->causedBy(auth()->user())
                ->useLog('make_created')
                ->withProperties(['method' => 'make_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created make ' . $make->name);
        return response()->json([
            'message' => 'Make created successfully.',
            'data' => new MakeResource($make->loadMissing(['subCategories'])),
        ], Response::HTTP_CREATED);
    }
}
