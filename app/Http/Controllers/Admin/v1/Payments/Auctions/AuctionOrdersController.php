<?php

namespace App\Http\Controllers\Admin\v1\Payments\Auctions;

use App\Actions\Admin\v1\Payments\Auctions\AuctionOrdersAction;
use App\Http\Resources\Admin\v1\Payments\Auction\AuctionsOrdersCollection;
use Carbon\Carbon;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Request;

final readonly class AuctionOrdersController 
{
    public function __construct(readonly AuctionOrdersAction $action)
    {
        
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $orders = $this->action->handle($request->all());
            return new JsonResponse(new AuctionsOrdersCollection($orders));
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
