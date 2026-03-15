<?php

declare(strict_types=1);

namespace App\Http\Controllers\Otp;

use App\Http\Requests\Otp\WhatsappVerifyOtpRequest;
use App\Services\WhatsappOtpService;
use Illuminate\Http\JsonResponse;

final readonly class WhatsappVerifyOtpController
{
    public function __construct(private WhatsappOtpService $service) {}

    public function __invoke(WhatsappVerifyOtpRequest $request): JsonResponse
    {
        $result = $this->service->verify((string) $request->input('phone_number'), (string) $request->input('otp'));
        return response()->json($result['body'], $result['status']);
    }
}
