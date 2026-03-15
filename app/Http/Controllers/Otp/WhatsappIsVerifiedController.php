<?php

declare(strict_types=1);

namespace App\Http\Controllers\Otp;

use App\Http\Requests\Otp\WhatsappIsVerifiedRequest;
use App\Services\WhatsappOtpService;
use Illuminate\Http\JsonResponse;

final readonly class WhatsappIsVerifiedController
{
    public function __construct(private WhatsappOtpService $service) {}

    public function __invoke(WhatsappIsVerifiedRequest $request): JsonResponse
    {
        $result = $this->service->isVerified((string) $request->input('phone_number'));
        return response()->json($result['body'], $result['status']);
    }
}
