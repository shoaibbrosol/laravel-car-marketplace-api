<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\v1\Users\UpdateRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Actions\Admin\v1\Users\UpdateUserAction;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Models\User;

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
