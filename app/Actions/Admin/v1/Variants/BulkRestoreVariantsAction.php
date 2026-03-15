<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants;

use App\Models\Variant;
use Illuminate\Support\Facades\DB;

final readonly class BulkRestoreVariantsAction
{
    /**
     * @param array<int,int|string> $ids
     * @return array{results: array<int,array{id:string|int,status:string,reason?:string}>}
     */
    public function handle(array $ids): array
    {
        $ids = array_values(array_unique($ids));
        $variants = Variant::onlyTrashed()->whereIn('id', $ids)->get();
        $found = $variants->keyBy('id');
        $results = [];

        DB::transaction(function () use ($ids, $found, &$results): void {
            foreach ($ids as $id) {
                $variant = $found->get($id);
                if (! $variant) {
                    $results[] = ['id' => $id, 'status' => 'not_found_or_not_archived'];
                    continue;
                }

                $variant->restore();
                $results[] = ['id' => $id, 'status' => 'restored'];

                activity()
                    ->performedOn($variant)
                    ->causedBy(auth()->user())
                    ->useLog('variant_restored')
                    ->withProperties(['method' => 'variant_restored', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has restored the variant ' . $variant->name);
            }
        });

        return ['results' => $results];
    }
}
