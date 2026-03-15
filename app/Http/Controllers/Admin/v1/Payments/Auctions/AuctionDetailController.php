<?php

namespace App\Http\Controllers\Admin\v1\Payments\Auctions;

use App\Http\Resources\Admin\v1\Payments\Auction\AuctionOrderCollection;
use App\Models\AuctionSheetDetail;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Request;

final readonly class AuctionDetailController 
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $order = AuctionSheetDetail::where('id', $request->id)
            ->with(['medias', 'order_item.order.payments.paymentGateway'])
            ->first();
            $order_response = new JsonResponse(new AuctionOrderCollection($order));

            return response()->json([
                'success' => true,
                'message' => 'Order found.',
                'data' => new AuctionOrderCollection($order),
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
