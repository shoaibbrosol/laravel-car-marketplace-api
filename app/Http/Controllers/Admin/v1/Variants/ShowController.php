<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Models\Variant;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Variants\VariantResource;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedInclude;

final class ShowController
{
    public function __invoke(Request $request, Variant $variant): VariantResource
    {
        // Use Spatie QueryBuilder to control includes via ?include=
        $record = QueryBuilder::for(Variant::class)
            ->allowedIncludes([
                AllowedInclude::relationship('vehicleModel'),
                AllowedInclude::relationship('vehicleModel.make'),
                AllowedInclude::relationship('subCategory'),
                AllowedInclude::relationship('medias'),
            ])
            ->whereKey($variant->getKey())
            ->firstOrFail();

        return new VariantResource($record);
    }
}
