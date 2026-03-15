<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use App\Http\Payloads\Admin\v1\Brands\DeleteBrandPayload;

final readonly class ForceDeleteAction
{
    /**
     * @return array<int>|null IDs of brands that were force deleted
     */
    public function handle(DeleteBrandPayload $payload): ?array
    {
        $deleted = collect();

        foreach ((array)$payload->brand_id as $id) {
            $brand = Brand::withTrashed()->find($id);

            if (!$brand) {
                continue;
            }

            DB::transaction(function () use ($brand, &$deleted, $id) {
                // Cascade force delete soft-deletable relations first if declared
                $relations = method_exists($brand, 'getAutoDeleteRelations')
                    ? $brand->getAutoDeleteRelations()
                    : [];

                foreach ($relations as $relation) {
                    if (method_exists($brand, $relation)) {
                        $relatedQuery = $brand->{$relation}()->withTrashed();
                        $relatedQuery->get()->each(function ($relModel) {
                            if (method_exists($relModel, 'forceDelete')) {
                                $relModel->forceDelete();
                            }
                        });
                    }
                }

                // Finally force delete the brand itself
                $brand->forceDelete();
                $deleted->push($id);

                // Log the force deletion
                activity()
                    ->performedOn($brand)
                    ->causedBy(auth()->user())
                    ->useLog('brand_force_deleted')
                    ->withProperties(['method' => 'brand_force_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has force deleted the brand: ' . $brand->name);

            });
        }

        if ($deleted->isEmpty()) {
            return null;
        }

        return $deleted->all();
    }
}
