<?php

namespace App\Http\Controllers\Mobile\v1\Auction;

use App\Actions\Client\v1\AuctionSheet\GetListAction;
use App\Http\Requests\Client\v1\Auction\GetAuctionListRequest;

final readonly class GetChassisListController
{
    public function __construct(private readonly GetListAction $getListAction)
    {
        
    }

    public function __invoke(GetAuctionListRequest $request)
    {
        $payload = $request->payload();
        $data = $this->getListAction->handle($payload->chassis_number);
        try {
            return response()->json([
                'success' => true,
                'message' => 'Auctions list get successfully.',
                'data' => $data['data'],
            ], 200);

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
