<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Actions\Admin\v1\Makes\RestoreMakeAction;
use App\Http\Requests\Admin\v1\Makes\RestoreRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class RestoreController
{
    public function __construct(
        private RestoreMakeAction $restoreMake,
    ) {}

    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $ids = $request->validated('make_id');
        $count = $this->restoreMake->handle($ids);

        activity()
                ->causedBy(auth()->user())
                ->useLog('make_restored')
                ->withProperties(['method' => 'make_restored', 'status' => 'success'])
                ->log(auth()->user()->name . ' restored make(s)');

        return response()->json([
            'message' => 'Make(s) restored successfully.',
            'count' => $count,
        ], Response::HTTP_OK);
    }
}
