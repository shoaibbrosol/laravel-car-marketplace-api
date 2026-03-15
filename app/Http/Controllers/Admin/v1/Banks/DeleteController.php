<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banks;

use App\Actions\Admin\v1\Banks\DeleteBankAction;
use App\Http\Requests\Admin\v1\Banks\DeleteRequest;
use Illuminate\Http\JsonResponse;

final class DeleteController
{
    public function __construct(private readonly DeleteBankAction $delete) {}

    public function __invoke(DeleteRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $this->delete->handle($ids);

        activity()
                ->causedBy(auth()->user())
                ->useLog('bank_deleted')
                ->withProperties(['method' => 'bank_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' deleted bank(s)');
        return response()->json([
            'message' => 'Bank(s) deleted successfully',
            'data' => [],
        ]);
    }
}
