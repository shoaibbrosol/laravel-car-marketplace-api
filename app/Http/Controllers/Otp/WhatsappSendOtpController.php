<?php

declare(strict_types=1);

namespace App\Http\Controllers\Otp;

use App\Http\Requests\Otp\WhatsappSendOtpRequest;
use App\Services\WhatsappOtpService;
use Illuminate\Http\JsonResponse;

final readonly class WhatsappSendOtpController
{
    public function __construct(private WhatsappOtpService $service) {}

    public function __invoke(WhatsappSendOtpRequest $request): JsonResponse
    {
        $result = $this->service->send((string) $request->input('phone_number'));
        return response()->json($result['body'], $result['status']);
    }
}
