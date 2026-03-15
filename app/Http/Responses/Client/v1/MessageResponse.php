<?php

declare(strict_types=1);

namespace App\Http\Responses\Client\v1;

use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class MessageResponse implements Responsable
{
    public function __construct(
        private string $message,
        private int $status = Response::HTTP_OK,
    ) {}

    public function toResponse($request): Response
    {
        return new JsonResponse(
            data: [
                'message' => $this->message,
            ],
            status: $this->status,
        );
    }
}
