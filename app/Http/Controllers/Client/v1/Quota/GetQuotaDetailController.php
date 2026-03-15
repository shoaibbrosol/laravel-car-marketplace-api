<?php

namespace App\Http\Controllers\Client\v1\Quota;

use App\Actions\Client\v1\Quota\GetQuotaDetailAction;

final readonly class GetQuotaDetailController 
{
    public function __construct(private readonly GetQuotaDetailAction $getQuotaDetailAction)
    {
        
    }
    public function __invoke()
    {
        try {
            $detail = $this->getQuotaDetailAction->handle();
            return response()->json([
                'success' => true,
                'message' => 'Quota detail get successfully.',
                'data' => $detail,
            ], 200);
        } catch (\Throwable $e) {
            $errors[] = [
                'id' => null,
                'field' => '*',
                'message' => 'Exception: ' . $e->getMessage(),
            ];
        }

    }
}
