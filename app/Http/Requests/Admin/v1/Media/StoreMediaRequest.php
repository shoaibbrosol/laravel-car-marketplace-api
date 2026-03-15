<?php

namespace App\Http\Requests\Admin\v1\Media;

use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\CreateMediaPayload;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'    => ['required', 'integer'],
            'model' => ['required', Rule::in(array_keys(MediaModels::models))], // extend if more models allowed

            'files'   => ['required', 'array', 'max:20'],
            'media_ids'   => ['nullable', 'array'],
            'files.*.type' => ['required', 'in:image,video,copy'],

            // If type=image -> validate file
            'files.*.file' => [
                'required_if:files.*.type,image',
                'file',
                'image',
                'max:5120', // 5MB
            ],

            // If type=video -> validate url
            'files.*.url' => [
                'required_if:files.*.type,video',
                'url',
                function ($attribute, $value, $fail) {
                    $allowedPatterns = [
                        '/^https?:\/\/(www\.)?youtube\.com\/watch\?v=[\w-]+/',
                        '/^https?:\/\/youtu\.be\/[\w-]+/',
                        '/^https?:\/\/(www\.)?vimeo\.com\/\d+/',
                    ];

                    $valid = false;
                    foreach ($allowedPatterns as $pattern) {
                        if (preg_match($pattern, $value)) {
                            $valid = true;
                            break;
                        }
                    }

                    if (! $valid) {
                        $fail("The $attribute must be a valid YouTube or Vimeo link.");
                    }
                },
            ],
            'files.*.media_ids' => [
                'required_if:files.*.type,copy',
                'array',
            ],
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): CreateMediaPayload
    {
        return new CreateMediaPayload( 
            id: $this->validated('id'),
            model: $this->validated('model'),
            files : $this->validated('files'),
            media_ids: $this->validated('media_ids')
        );
    }
}
