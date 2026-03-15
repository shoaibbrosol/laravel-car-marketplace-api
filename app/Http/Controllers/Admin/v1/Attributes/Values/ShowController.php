<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedInclude;
use App\Http\Resources\Admin\v1\AttributeValues\AttributeValueResource;

final readonly class ShowController
{
    public function __invoke(AttributeValue $attributeValue, Request $request)
    {
        $attributeValue = QueryBuilder::for(AttributeValue::query()->whereKey($attributeValue->getKey()))
            ->allowedIncludes([
                AllowedInclude::relationship('attribute'),
            ])
            ->firstOrFail();

        return new AttributeValueResource($attributeValue);
    }
}
