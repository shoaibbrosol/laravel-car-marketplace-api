<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banks;

use App\Models\Bank;
use Illuminate\Http\JsonResponse;

final class ShowController
{
    public function __invoke(Bank $bank): JsonResponse
    {
        return response()->json([
            'message' => 'Bank fetched successfully',
            'data' => $bank,
        ]);
    }
}
