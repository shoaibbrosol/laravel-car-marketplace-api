<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Http\Payloads\Admin\v1\Attributes\DeleteAttributePayload;
use App\Models\Attribute;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

final readonly class ForceDeleteAttributeAction
{
    /**
     * @return array<int>|null IDs of attributes that were force deleted
     */
    public function handle(DeleteAttributePayload $payload): ?array
    {
        $deleted = collect();

        foreach ((array) $payload->attribute_id as $id) {
            $attribute = Attribute::withTrashed()->find($id);

            if (!$attribute) {
                continue;
            }

            DB::transaction(function () use ($attribute, &$deleted, $id) {
                // Cascade force delete related soft-deletable relations first
                // $relations = method_exists($attribute, 'getAutoDeleteRelations')
                //     ? $attribute->getAutoDeleteRelations()
                //     : [];

                // foreach ($relations as $relation) {
                //     if (method_exists($attribute, $relation)) {
                //         $relatedQuery = $attribute->{$relation}()->withTrashed();
                //         $relatedQuery->get()->each(function ($relModel) {
                //             if (method_exists($relModel, 'forceDelete')) {
                //                 $relModel->forceDelete();
                //             }
                //         });
                //     }
                // }

                // Finally force delete the attribute itself
                $attribute->recursiveForceDelete();
                activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_deleted')
                ->withProperties(['method' => 'attribute_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' deleted attribute ' . $attribute->name);
                $deleted->push($id);
            });
        }

        if ($deleted->isEmpty()) {
            return null;
        }

        return $deleted->all();
    }
}
