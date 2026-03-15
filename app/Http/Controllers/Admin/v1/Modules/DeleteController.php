<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Models\Module;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __invoke(Module $module)
    {
        $module->delete();

        activity()
            ->performedOn($module)
            ->causedBy(auth()->user())
            ->useLog('module_deleted')
            ->withProperties(['method' => 'module_deleted', 'status' => 'success'])
            ->log(auth()->user()->name . ' deleted module ' . $module->name);

        return response()->json([
            'message' => 'Module deleted successfully',
        ], Response::HTTP_OK);
    }
}
