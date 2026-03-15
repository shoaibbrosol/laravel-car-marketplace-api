<?php

namespace App\Actions\Admin\v1\Modules;

use App\Models\Module;
use App\Models\SubscriptionProduct;
use App\Http\Payloads\Admin\v1\Modules\UpdateModulePayload;

final class UpdateModuleAction
{
    public function handle(Module $module, UpdateModulePayload $payload): Module
    {
        $data = array_filter([
            'name' => $payload->name,
            'code' => $payload->code,
            'category' => $payload->category,
            'status' => $payload->status,
        ], fn($value) => $value !== null);

        $module->update($data);

        if ($payload->subscriptionProductIds !== null) {
            SubscriptionProduct::query()
                ->where('module_id', $module->id)
                ->whereNotIn('id', $payload->subscriptionProductIds)
                ->update(['module_id' => null]);

            SubscriptionProduct::query()
                ->whereIn('id', $payload->subscriptionProductIds)
                ->update(['module_id' => $module->id]);
        }

        return $module->fresh();
    }
}
