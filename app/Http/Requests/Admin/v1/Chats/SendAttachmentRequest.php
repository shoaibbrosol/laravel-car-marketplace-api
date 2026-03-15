<?php

namespace App\Http\Requests\Admin\v1\Chats;

use Illuminate\Foundation\Http\FormRequest;

class SendAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attachments' => [
                'required',
                'array',
                'max:10', 
            ],
            'attachments.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'attachments.required' => 'Please attach at least one file.',
            'attachments.max' => 'You can upload a maximum of 10 attachments.',
            'attachments.*.mimes' => 'Only images and PDF attachments are allowed.',
            'attachments.*.max' => 'Each file must not exceed 10MB.',
        ];
    }
}
