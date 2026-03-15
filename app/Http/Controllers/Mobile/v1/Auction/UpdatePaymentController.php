<?php

namespace App\Http\Controllers\Mobile\v1\Auction;

use App\Actions\Client\v1\AuctionSheet\UpdatePaymentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\v1\Auction\UpdatePaymentRequest;

class UpdatePaymentController extends Controller
{
     public function __construct(private readonly UpdatePaymentAction $storeAction)
    {
        
    }

    public function __invoke(UpdatePaymentRequest $request)
    {
        try {
            $data = $this->storeAction->handle($request->payload());

            return response()->json([
                'success' => true,
                'message' => 'Auction payment updated successfully.',
                'data' => $data['data'],
                'url' => $data['url'],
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
            dd($e);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
