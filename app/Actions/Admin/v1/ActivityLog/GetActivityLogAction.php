<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\ActivityLog;

use App\Enums\Admin\v1\ActivityLogModels;
use App\Http\Payloads\Admin\v1\ActivityLog\GetActivityLogPayload;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Pagination\Cursor;
use Illuminate\Pagination\CursorPaginator;
use Carbon\Carbon;

final readonly class GetActivityLogAction
{
    public function handle(GetActivityLogPayload $payload): CursorPaginator
    {
        $modelEnum = ActivityLogModels::models[$payload->model] ?? null;
        $modelClass = $modelEnum['value'];
        
        if (!$modelClass || !class_exists($modelClass)) {
            abort(400, "Invalid model type: {$payload->model}");
        }

        $user = auth()->user();

        // Start building the query
        $query = Activity::query()
            ->select('id', 'log_name', 'description', 'subject_type', 'event', 
                     'subject_id', 'causer_type', 'causer_id', 'properties', 
                     'batch_uuid', 'created_at', 'updated_at')
            ->where('subject_type', $modelClass);

        // Apply filters
        $this->applyFilters($query, $payload, $user);

        // Apply cursor pagination
        return $query
            ->orderBy('id', 'desc')
            ->cursorPaginate(
                perPage: $payload->per_page,
                cursor: $payload->cursor ? Cursor::fromEncoded($payload->cursor) : null
            );
    }

    private function applyFilters($query, GetActivityLogPayload $payload, $user): void
    {
        // Only non-admin users see their own logs
        $query->when(!$user->hasRole('super-admin'), function ($q) use ($user) {
            $q->where('causer_id', $user->id);
        });

        // Optional filters using when()
        $query->when($payload->causer_type, fn($q) => $q->where('causer_type', $payload->causer_type))
            ->when($payload->event, fn($q) => $q->where('event', $payload->event))
            ->when($payload->log_name, function ($q) use ($payload) {
                // Apply LIKE for log_name
                $searchTerm = '%' . $payload->log_name . '%';
                $q->where('log_name', 'like', $searchTerm);
            })
            ->when($payload->subject_id, fn($q) => $q->where('subject_id', $payload->subject_id))
            ->when($payload->start_date, fn($q) => $q->whereDate('created_at', '>=', Carbon::parse($payload->start_date)))
            ->when($payload->end_date, fn($q) => $q->whereDate('created_at', '<=', Carbon::parse($payload->end_date)))
            ->when($payload->search, function ($q) use ($payload) {
                // Apply LIKE for log_name, description, and properties
                $searchTerm = '%' . $payload->search . '%';
                $q->where(function ($q2) use ($searchTerm, $payload) {
                    // Search in log_name, description, and properties
                    $q2->where('log_name', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhereJsonContains('properties', $payload->search);
                });
            });
    }


}
