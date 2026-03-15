<?php

declare(strict_types=1);

namespace App\Http\Controllers\Otp;

use App\Http\Requests\Otp\WhatsappResendOtpRequest;
use App\Services\WhatsappOtpService;
use Illuminate\Http\JsonResponse;

final readonly class WhatsappResendOtpController
{
    public function __construct(private WhatsappOtpService $service) {}

    public function __invoke(WhatsappResendOtpRequest $request): JsonResponse
    {
        $result = $this->service->resend((string) $request->input('phone_number'));
        return response()->json($result['body'], $result['status']);
    }
}
