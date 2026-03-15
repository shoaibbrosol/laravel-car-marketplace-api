<?php

namespace App\Http\Controllers\Admin\v1\Payments\Quota;

use App\Http\Resources\Admin\v1\Payments\Quota\QuotaHistoryListResource;
use App\Models\QuotaHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class QuotaHistoryListController
{
    public function __invoke(Request $request)
    {
        try {
            $orders = QueryBuilder::for(QuotaHistory::class)
                ->where('quota_id', $request->id)
                ->with('quota')
                ->select(['*'])
                ->orderBy('created_at', 'desc')
                ->getEloquentBuilder()
                ->paginate(
                    request()->get('per_page', config('app.pagination.limit', 10)),
                    ['*'],
                    'page',
                    request()->get('page', 1)
                );

            return new JsonResponse(new QuotaHistoryListResource($orders));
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
