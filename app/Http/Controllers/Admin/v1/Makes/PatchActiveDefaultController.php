<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Http\Requests\Admin\v1\Makes\PatchActiveDefaultRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Make;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final class PatchActiveDefaultController
{
    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        $validated = $request->validated();
        $makeIds = $validated['make_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($makeIds as $makeId) {
            $make = Make::findOrFail($makeId);

            switch ($action) {
                case 'active':
                    $success = $make->update(['is_active' => true]);
                    break;
                case 'in-active':
                    $success = $make->update(['is_active' => false]);
                    break;
                case 'default':
                    $success = $make->update(['is_default' => true]);
                    break;
                case 'not-default':
                    $success = $make->update(['is_default' => false]);
                    break;
            }

            activity()
                ->performedOn($make)
                ->causedBy(auth()->user())
                ->useLog('make_updated')
                ->withProperties(['method' => 'make_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated the status of make ' . $make->name . ' to ' . $action);
            if (!$success) {
                break;
            }
        }

        if (!$success) {
            return new MessageResponse(
                message: __('make.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('make.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
