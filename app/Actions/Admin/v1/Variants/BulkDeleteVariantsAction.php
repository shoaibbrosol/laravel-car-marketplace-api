<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants;

use App\Models\Variant;
use Illuminate\Support\Facades\DB;

final readonly class BulkDeleteVariantsAction
{
    /**
     * @param array<int,int|string> $ids
     * @return array{results: array<int,array{id:string|int,status:string,reason?:string}>}
     */
    public function handle(array $ids): array
    {
        $ids = array_values(array_unique($ids));
        $variants = Variant::query()->whereIn('id', $ids)->get();
        $found = $variants->keyBy('id');
        $results = [];

        DB::transaction(function () use ($ids, $found, &$results): void {
            foreach ($ids as $id) {
                $variant = $found->get($id);
                if (! $variant) {
                    $results[] = ['id' => $id, 'status' => 'not_found'];
                    continue;
                }

                if ($variant->is_default) {
                    $variant->is_default = false;
                    $variant->save();
                }

                $variant->recursiveSoftDelete();
                $results[] = ['id' => $id, 'status' => 'deleted'];
                
                activity()
                    ->performedOn($variant)
                    ->causedBy(auth()->user())
                    ->useLog('variant_soft_deleted')
                    ->withProperties(['method' => 'variant_soft_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has soft deleted the variant ' . $variant->name);

            }
        });

        return ['results' => $results];
    }
}
