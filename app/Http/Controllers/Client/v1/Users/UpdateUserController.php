<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Users;

use App\Actions\Client\v1\Users\UpdateUserAction;
use App\Http\Requests\Client\v1\Users\UpdateRequest;
use App\Http\Resources\Client\v1\Users\UserResource;
use App\Http\Responses\Client\v1\MessageResponse;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateUserController
{
    
    public function __construct(
        private UpdateUserAction $updateUser,
    ) {}

    public function __invoke(UpdateRequest $request, User $user)
    {
        $user = $this->updateUser->handle(
            payload: $request->payload(),
        );
        if (! $user) {
            return new MessageResponse(
                message: __('user.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }
         return response()->json([
            'message' => __('user.v1.update.success'),
            'data' => new UserResource($user->loadMissing(['roles'])),
        ]);

    }

}
