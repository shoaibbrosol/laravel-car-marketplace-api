<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Http\Resources\Admin\v1\Modules\ModuleResource;
use App\Models\Module;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(Module $module): JsonResponse
    {
        return new JsonResponse(new ModuleResource($module->loadMissing(['products'])));
    }
}
