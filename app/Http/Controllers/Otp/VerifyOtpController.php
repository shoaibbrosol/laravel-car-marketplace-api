<?php

declare(strict_types=1);
namespace App\Http\Controllers\Otp;

use App\Actions\Admin\v1\Otp\VerifyOtpAction;
use App\Http\Requests\Otp\VerifyOtpRequest;
use Illuminate\Validation\ValidationException;

final readonly class VerifyOtpController
{
     public function __construct(
        private VerifyOtpAction $action
    ) {}

    public function __invoke(VerifyOtpRequest $request)
    {
        try {

            $response = $this->action->handle($request->payload());

            return response()->json($response);
        }
        catch (ValidationException $e) {
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        }
    }
}
