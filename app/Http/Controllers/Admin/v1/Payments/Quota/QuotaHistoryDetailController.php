<?php

namespace App\Http\Controllers\Admin\v1\Payments\Quota;

use App\Http\Resources\Admin\v1\Payments\Quota\QuotaHistoryListResource;
use App\Http\Resources\Admin\v1\Payments\Quota\QuotaHistoryResource;
use App\Models\QuotaHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class QuotaHistoryDetailController
{
    public function __invoke(Request $request)
    {
        try {
            $detail = QuotaHistory::where('id', $request->id)
            ->with('quota.medias')
            ->first();

            $order_response = new JsonResponse(new QuotaHistoryResource($detail));

            return response()->json([
                'success' => true,
                'message' => 'Order found.',
                'data' => new QuotaHistoryResource($detail),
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
