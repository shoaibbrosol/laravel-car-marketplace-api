<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banks;

use App\Actions\Admin\v1\Banks\CreateBankAction;
use App\Http\Requests\Admin\v1\Banks\StoreRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class StoreController
{
    public function __construct(private readonly CreateBankAction $create) {}

    public function __invoke(StoreRequest $request): JsonResponse
    {
        $bank = $this->create->handle($request->validated());

        activity()
                ->performedOn($bank)
                ->causedBy(auth()->user())
                ->useLog('bank_created')
                ->withProperties(['method' => 'bank_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created bank ' . $bank->name);
        if (! $bank) {
            return response()->json([
                'message' => 'Failed to create bank',
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'message' => 'Bank created successfully',
            'data' => $bank,
        ], Response::HTTP_CREATED);
    }
}
