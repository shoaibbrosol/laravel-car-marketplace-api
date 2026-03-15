<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Users;

use App\Actions\Client\v1\Users\DeleteUserAction;
use App\Actions\Client\v1\Users\UpdateUserAction;
use App\Http\Requests\Client\v1\Users\UpdateRequest;
use App\Http\Resources\Client\v1\Users\UserResource;
use App\Http\Responses\Client\v1\MessageResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class DeleteUserController
{
    
    public function __construct(
        private DeleteUserAction $updateUser,
    ) {}

    public function __invoke(Request $request)
    {
        $this->updateUser->handle($request);
        
         return response()->json([
            'message' => 'Your account has been deleted.',
        ]);

    }

}
