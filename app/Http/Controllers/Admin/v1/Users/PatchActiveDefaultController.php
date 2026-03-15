<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Actions\Admin\v1\Users\UpdateUserActiveAction;
use App\Actions\Admin\v1\Users\UpdateUserDefaultAction;
use App\Http\Requests\Admin\v1\Users\PatchActiveDefaultRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use App\Models\User;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateUserActiveAction $updateActiveAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        try {
            $validated = $request->validated();
            $userIds = $validated['user_ids'];
            $action = $validated['action'];
            $success = true;

            foreach ($userIds as $userId) {
                $user = User::findOrFail($userId);
                
                switch ($action) {
                    case 'active':
                        $success = $this->updateActiveAction->execute($user, true);
                        break;
                    case 'in-active':
                        $success = $this->updateActiveAction->execute($user, false);
                        break;
                }

                if (!$success) {
                    break;
                }
            }

            if (!$success) {
                return new MessageResponse(
                    message: __('user.v1.update.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }

            return new MessageResponse(
                message: __('user.v1.update.success'),
                status: Response::HTTP_ACCEPTED,
            );

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data'  => [],
                'last_page' => 0,
                'total' => 0,
            ], 403); // AF-3
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to found user(s). Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
