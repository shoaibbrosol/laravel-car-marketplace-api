<?php

declare(strict_types=1);
namespace App\Http\Controllers\Otp;

use App\Actions\Admin\v1\Otp\ResendOtpAction;
use App\Http\Requests\Otp\ResendOtpRequest;
use App\Http\Requests\Otp\VerifyOtpRequest;
use Illuminate\Validation\ValidationException;

final readonly class ResendOtpController
{
     public function __construct(
        private ResendOtpAction $action
    ) {}

    public function __invoke(ResendOtpRequest $request)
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
