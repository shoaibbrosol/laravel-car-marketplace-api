<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Http\Payloads\Admin\v1\Attributes\DeleteAttributePayload;
use App\Models\Attribute;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use App\Helpers\RestoreHelper;

final readonly class RestoreAttributeAction
{
    public function handle(DeleteAttributePayload $payload): Attribute|EloquentCollection|null
    {
        $restored = collect();

        foreach ((array) $payload->attribute_id as $id) {
            $attribute = Attribute::withTrashed()->find($id);

            if (! $attribute) {
                continue;
            }

            DB::transaction(function () use ($attribute, &$restored) {
                $attribute->restore();

                $relations = method_exists($attribute, 'getAutoDeleteRelations')
                    ? $attribute->getAutoDeleteRelations()
                    : [];
                RestoreHelper::cascadeRestore($attribute, $relations);

                $restored->push(
                    $attribute->fresh()->load(['attributeValues'])
                );

                activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_restored')
                ->withProperties(['method' => 'attribute_restored', 'status' => 'success'])
                ->log(auth()->user()->name . ' restored attribute ' . $attribute->name);
            });
        }

        if ($restored->isEmpty()) {
            return null;
        }

        if ($restored->count() === 1) {
            return $restored->first();
        }

        return new EloquentCollection($restored->all());
    }
}
