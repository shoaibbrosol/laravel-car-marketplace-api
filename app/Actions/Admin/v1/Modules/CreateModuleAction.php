<?php

namespace App\Actions\Admin\v1\Modules;

use App\Models\Module;
use App\Models\SubscriptionProduct;
use App\Http\Payloads\Admin\v1\Modules\CreateModulePayload;

final class CreateModuleAction
{
    public function handle(CreateModulePayload $payload): Module
    {
        $module = Module::create([
            'name' => $payload->name,
            'code' => $payload->code,
            'category' => $payload->category,
            'status' => $payload->status,
        ]);

        if (!empty($payload->subscriptionProductIds)) {
            SubscriptionProduct::query()
                ->whereIn('id', $payload->subscriptionProductIds)
                ->update(['module_id' => $module->id]);
        }

        return $module->fresh();
    }
}
