<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Actions\Admin\v1\Makes\UpdateMakeAction;
use App\Http\Requests\Admin\v1\Makes\UpdateRequest;
use App\Http\Resources\Admin\v1\Makes\MakeResource;
use App\Models\Make;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class UpdateController
{
    public function __construct(
        private readonly UpdateMakeAction $updateMake,
    ) {}

    public function __invoke(UpdateRequest $request, Make $make): JsonResponse
    {
        $updated = $this->updateMake->handle(
            make: $make,
            payload: $request->validated(),
        );

        activity()
                ->performedOn($make)
                ->causedBy(auth()->user())
                ->useLog('make_updated')
                ->withProperties(['method' => 'make_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated make ' . $make->name);
        if (! $updated) {
            return response()->json([
                'message' => 'Failed to update make.',
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'message' => 'Make updated successfully.',
            'data' => new MakeResource($make),
        ], Response::HTTP_ACCEPTED);
    }
}
