<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reset_url' => $this['reset_url'] ?? null,
            'status' => 'success',
            'message' => ($this['status'] == 'passwords.throttled') ? 'Forgot password request tries exceeded - Please try again after few minutes' : false,
            'email_status' => $this['message'],
        ];
    }
}
