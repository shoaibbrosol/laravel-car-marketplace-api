<?php

namespace App\Http\Requests\Admin\v1\ActivityLog;

use App\Enums\Admin\v1\ActivityLogModels;
use App\Http\Payloads\Admin\v1\ActivityLog\GetActivityLogPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetActivityLogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "model" => [
                "required",
                Rule::in(array_keys(ActivityLogModels::models))
            ],
            "cursor" => "nullable|string",
            "per_page" => "nullable|integer|min:1|max:100",
            "causer_id" => "nullable|integer|exists:users,id",
            "event" => "nullable|string|max:255",
            "log_name" => "nullable|string|max:255",
            "start_date" => "nullable|date_format:Y-m-d",
            "end_date" => "nullable|date_format:Y-m-d|after_or_equal:start_date",
            "search" => "nullable|string|max:255",
            "subject_id" => "nullable|integer",
            "causer_type" => "nullable|string",
        ];
    }

    public function payload(): GetActivityLogPayload
    {
        return new GetActivityLogPayload(
            model: $this->validated('model'),
            cursor: $this->validated('cursor'),
            per_page: $this->validated('per_page', config('app.pagination.limit', 10)),
            causer_id: $this->validated('causer_id'),
            event: $this->validated('event'),
            log_name: $this->validated('log_name'),
            start_date: $this->validated('start_date'),
            end_date: $this->validated('end_date'),
            search: $this->validated('search'),
            subject_id: $this->validated('subject_id'),
            causer_type: $this->validated('causer_type'),
        );
    }
}