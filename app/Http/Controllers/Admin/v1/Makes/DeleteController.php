<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Actions\Admin\v1\Makes\DeleteMakeAction;
use App\Http\Requests\Admin\v1\Makes\DeleteRequest;
use App\Http\Resources\Admin\v1\Makes\MakeResource;
use App\Models\Make;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final readonly class DeleteController
{
    public function __construct(
        private DeleteMakeAction $deleteMake,
    ) {}

    public function __invoke(DeleteRequest $request): JsonResponse
    {
        $ids = $request->validated('make_id');

        DB::transaction(function () use ($ids): void {
            $makes = Make::whereIn('id', $ids)->get();
            foreach ($makes as $make) {
                $this->deleteMake->handle($make);
                activity()
                ->performedOn($make)
                ->causedBy(auth()->user())
                ->useLog('make_deleted')
                ->withProperties(['method' => 'make_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' deleted make ' . $make->name);
            }
        });

        $deleted = Make::withTrashed()->whereIn('id', $ids)->get();

        return response()->json([
            'message' => 'Make(s) soft deleted successfully.',
            'data' => MakeResource::collection($deleted),
        ], Response::HTTP_OK);
    }
}
