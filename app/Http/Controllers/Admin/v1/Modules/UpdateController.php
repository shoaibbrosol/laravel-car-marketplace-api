<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Models\Module;
use App\Http\Requests\Admin\v1\Modules\UpdateRequest;
use App\Actions\Admin\v1\Modules\UpdateModuleAction;
use App\Http\Resources\Admin\v1\Modules\ModuleResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateModuleAction $updateModule,
    ) {}

    public function __invoke(UpdateRequest $request, Module $module)
    {
        $module = $this->updateModule->handle(
            module: $module,
            payload: $request->payload(),
        );

        $module->loadMissing(['products']);

        activity()
            ->performedOn($module)
            ->causedBy(auth()->user())
            ->useLog('module_updated')
            ->withProperties(['method' => 'module_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' updated module ' . $module->name);

        return response()->json([
            'message' => 'Module updated successfully',
            'data' => new ModuleResource($module),
        ], Response::HTTP_OK);
    }
}
