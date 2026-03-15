<?php

namespace App\Http\Requests\Admin\v1\Chats;

use App\Enums\Admin\v1\ChatEnums;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Chats\GetOrCreateConversationPayload;
use Illuminate\Validation\Rule;

class GetOrCreateConversationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'type_id' => ['required', 'integer'],
            'type' => ['required', 'string', 
            Rule::in(array_keys(ChatEnums::models))
            ],
        ];
    }

    public function toPayload(): GetOrCreateConversationPayload
    {
        return new GetOrCreateConversationPayload(
            user_id: $this->validated('user_id'),
            type_id: $this->validated('type_id'),
            type: $this->validated('type'),
        );
    }
}
