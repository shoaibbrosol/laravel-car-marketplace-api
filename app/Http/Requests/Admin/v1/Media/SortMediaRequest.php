<?php

namespace App\Http\Requests\Admin\v1\Media;

use App\Http\Payloads\Admin\v1\Media\SortMediaPayload;
use Illuminate\Foundation\Http\FormRequest;

class SortMediaRequest extends FormRequest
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
            "media_ids" => [
                "required",
                "array"
            ],
            "media_ids.*" => ["array"],
            "media_ids.*.*" => ['integer', 'exists:media,id']
        ];
    }

    public function payload(): SortMediaPayload
    {
        return new SortMediaPayload(
            media_ids: $this->validated('media_ids', [])
        );
    }
}
