<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\GetUnreadCountPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetUnreadCountRequest extends FormRequest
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
            'type' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): GetUnreadCountPayload
    {
        return new GetUnreadCountPayload(
            user_id: Auth::id(),
            type: $this->validated('type'),
        );
    }
}