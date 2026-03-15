<?php

namespace App\Http\Requests\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\GetMediaPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetMediaRequest extends FormRequest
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
                Rule::in(array_keys(MediaModels::models))
            ],
            "ids" => [
                "nullable",
                "array",
                "exists:media,id"
            ]
        ];
    }

    public function payload(): GetMediaPayload
    {
        return new GetMediaPayload(
            model: $this->validated('model'),
            ids: $this->validated('ids', [])
        );
    }
}
