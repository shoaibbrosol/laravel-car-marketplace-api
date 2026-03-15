<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Models\Module;
use App\Http\Requests\Admin\v1\Modules\ToggleStatusRequest;
use App\Http\Resources\Admin\v1\Modules\ModuleResource;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final readonly class ToggleStatusController
{
    public function __invoke(ToggleStatusRequest $request, Module $module)
    {
        $currentStatus = $module->status;
        $newStatus = $request->validated()['status'];

        // Only toggle if the status is actually different
        if ($currentStatus !== $newStatus) {
            $module->update(['status' => $newStatus]);

            activity()
                ->performedOn($module)
                ->causedBy(Auth::user())
                ->useLog('module_status_toggled')
                ->withProperties([
                    'method' => 'module_status_toggled',
                    'status' => 'success',
                    'old_status' => $currentStatus,
                    'new_status' => $newStatus,
                ])
                ->log(Auth::user()->name . ' toggled module ' . $module->name . ' status from ' . $currentStatus . ' to ' . $newStatus);
        }

        return response()->json([
            'message' => 'Module status updated successfully',
            'data' => new ModuleResource($module),
        ], Response::HTTP_OK);
    }
}
