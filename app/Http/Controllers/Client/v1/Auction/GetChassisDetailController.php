<?php

namespace App\Http\Controllers\Client\v1\Auction;

use App\Actions\Client\v1\AuctionSheet\GetDetailAction;
use App\Events\Marketing\AuctionSheetVerificationStarted;
use App\Http\Requests\Client\v1\Auction\GetAuctionDetailRequest;

final readonly class GetChassisDetailController
{
    public function __construct(private readonly GetDetailAction $getDetailAction)
    {
        
    }

    public function __invoke(GetAuctionDetailRequest $request)
    {
        $payload = $request->payload();
        $user = auth()->user();
        $data = $this->getDetailAction->handle($payload->auction_id, $payload->chassis_number, $payload->lot_id);
        try {
            if ($user) {
                $carName = null;

                if (is_array($data)) {
                    $carName = $data['data'][0]['car_name']
                        ?? $data['data'][0]['model']
                        ?? $data['data'][0]['name']
                        ?? null;
                } elseif (is_object($data) && isset($data->data[0])) {
                    $first = $data->data[0];
                    $carName = $first->car_name
                        ?? $first->model
                        ?? $first->name
                        ?? null;
                }

                AuctionSheetVerificationStarted::dispatch(
                    (string) $payload->auction_id,
                    (string) ($user->name ?? ''),
                    (int) $user->id,
                    $carName
                );
            }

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
