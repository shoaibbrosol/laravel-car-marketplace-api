<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banks;

use App\Actions\Admin\v1\Banks\UpdateBankAction;
use App\Http\Requests\Admin\v1\Banks\UpdateRequest;
use App\Models\Bank;
use Illuminate\Http\JsonResponse;

final class UpdateController
{
    public function __construct(private readonly UpdateBankAction $update) {}

    public function __invoke(UpdateRequest $request, Bank $bank): JsonResponse
    {
        $bank = $this->update->handle($bank, $request->validated());

        activity()
                ->performedOn($bank)
                ->causedBy(auth()->user())
                ->useLog('bank_updated')
                ->withProperties(['method' => 'bank_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated bank ' . $bank->name);
        return response()->json([
            'message' => 'Bank updated successfully',
            'data' => $bank,
        ]);
    }
}
