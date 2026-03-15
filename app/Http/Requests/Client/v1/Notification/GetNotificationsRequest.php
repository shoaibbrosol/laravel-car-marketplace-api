<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\GetNotificationsPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetNotificationsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'is_read' => ['sometimes', 'boolean'],
            'type' => ['sometimes', 'string', 'max:255'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'search' => ['sometimes', 'string', 'max:255'],
            'sort_by' => ['sometimes', 'string', 'in:created_at,read_at,notification_type,id'],
            'sort_order' => ['sometimes', 'string', 'in:asc,desc'],
            'include_stats' => ['sometimes', 'boolean'],
            'include_stats_filtered' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'cursor' => ['sometimes', 'string'],
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): GetNotificationsPayload
    {
        return new GetNotificationsPayload(
            user_id: Auth::id(),
            is_read: $this->validated('is_read'),
            type: $this->validated('type'),
            start_date: $this->validated('start_date'),
            end_date: $this->validated('end_date'),
            search: $this->validated('search'),
            sort_by: $this->validated('sort_by', 'created_at'),
            sort_order: $this->validated('sort_order', 'desc'),
            include_stats: $this->validated('include_stats', false),
            include_stats_filtered: $this->validated('include_stats_filtered', false),
            per_page: $this->validated('per_page', config('app.pagination.limit', 10)),
            cursor: $this->validated('cursor'),
        );
    }
    

    protected function prepareForValidation(): void
    {
        $this->merge([
            'include_stats' => filter_var($this->input('include_stats'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'include_stats_filtered' => filter_var($this->input('include_stats_filtered'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
        ]);
    }
}