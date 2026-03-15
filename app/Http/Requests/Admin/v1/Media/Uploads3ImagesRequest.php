<?php

namespace App\Http\Requests\Admin\v1\Media;

use App\Http\Payloads\Admin\v1\Media\SortMediaPayload;
use App\Http\Payloads\Admin\v1\Media\Uploads3ImagePayload;
use Illuminate\Foundation\Http\FormRequest;

class Uploads3ImagesRequest extends FormRequest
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
            'id' => ['required', 'string'],
            'model' => ['required', 'string'],
        ];
    }

    public function payload(): Uploads3ImagePayload
    {

        return new Uploads3ImagePayload(
            id: $this->validated('id', ''),
            model: $this->validated('model', '')
        );
    }
}
