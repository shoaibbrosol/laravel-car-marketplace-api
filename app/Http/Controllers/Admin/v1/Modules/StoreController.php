<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Http\Requests\Admin\v1\Modules\StoreRequest;
use App\Actions\Admin\v1\Modules\CreateModuleAction;
use App\Http\Resources\Admin\v1\Modules\ModuleResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class StoreController
{
    public function __construct(
        private CreateModuleAction $createModule,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $module = $this->createModule->handle(
            payload: $request->payload(),
        );

        $module->loadMissing(['products']);

        activity()
            ->performedOn($module)
            ->causedBy(auth()->user())
            ->useLog('module_created')
            ->withProperties(['method' => 'module_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' created module ' . $module->name);

        return response()->json([
            'message' => 'Module created successfully',
            'data' => new ModuleResource($module),
        ], Response::HTTP_CREATED);
    }
}
