<?php

namespace App\Http\Controllers\General;

use App\Enums\Admin\v1\BeHalfEnum;
use App\Http\Requests\General\BeHalfRequest;
use App\Models\UserBehalfModel;

final readonly class StoreBehalfController
{
    public function __invoke(BeHalfRequest $request)
    {
        $model = BeHalfEnum::models[$request->type]['model'];
        UserBehalfModel::create([
            'agent_id' => $request->action_by,
            'user_id' => auth()->user()->id,
            'object_type' => $model,
            'object_id' => $request->type_id,
            'action' => $request->action,
            'action_by' => $request->action_by
        ]);

        return response()->json([
            'status' => true,
            'message' =>  'Created record'
        ]);
    }
}
