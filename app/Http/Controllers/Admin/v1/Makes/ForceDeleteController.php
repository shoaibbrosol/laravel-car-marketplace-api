<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Actions\Admin\v1\Makes\ForceDeleteMakeAction;
use App\Http\Requests\Admin\v1\Makes\ForceDeleteRequest;
use App\Models\Make;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteMakeAction $forceDeleteMake,
    ) {}

    public function __invoke(ForceDeleteRequest $request): JsonResponse
    {
        $ids = $request->validated('make_id');

        DB::transaction(function () use ($ids): void {
            $makes = Make::withTrashed()->whereIn('id', $ids)->get();
            foreach ($makes as $make) {
                $this->forceDeleteMake->handle($make);
                activity()
                ->performedOn($make)
                ->causedBy(auth()->user())
                ->useLog('make_force_deleted')
                ->withProperties(['method' => 'make_force_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' permanently deleted make ' . $make->name);
            }
        });

        return response()->json([
            'message' => 'Make(s) permanently deleted successfully.',
            'count' => count($ids),
        ], Response::HTTP_OK);
    }
}
