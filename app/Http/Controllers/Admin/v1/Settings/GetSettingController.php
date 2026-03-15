<?php

namespace App\Http\Controllers\Admin\v1\Settings;

use Spatie\QueryBuilder\QueryBuilder;
use App\Models\Setting;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;

final readonly class GetSettingController 
{

    public function __invoke(Request $request, Setting $setting) : JsonResponse
    {
        try {
             $record = QueryBuilder::for(Setting::class)
                ->allowedFilters([
                    AllowedFilter::exact("group")
                ])
                ->select('key as name', 'value')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Setting fetched successfully.',
                'data' => $record,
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
