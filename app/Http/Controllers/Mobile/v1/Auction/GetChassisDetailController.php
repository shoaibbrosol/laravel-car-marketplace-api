<?php

namespace App\Http\Controllers\Mobile\v1\Auction;

use App\Actions\Client\v1\AuctionSheet\GetDetailAction;
use App\Http\Requests\Client\v1\Auction\GetAuctionDetailRequest;

final readonly class GetChassisDetailController
{
    public function __construct(private readonly GetDetailAction $getDetailAction)
    {
        
    }

    public function __invoke(GetAuctionDetailRequest $request)
    {
        $payload = $request->payload();
        $data = $this->getDetailAction->handle($payload->auction_id, $payload->chassis_number);
        try {
            return response()->json([
                'success' => true,
                'message' => 'Auction detail get successfully.',
                'data' => $data,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
