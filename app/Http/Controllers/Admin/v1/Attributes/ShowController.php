<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Models\Attribute;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedInclude;
use App\Http\Resources\Admin\v1\Attributes\AttributeResource;

final readonly class ShowController
{
    public function __invoke(Attribute $attribute, Request $request)
    {
        $attribute = QueryBuilder::for(Attribute::query()->whereKey($attribute->getKey()))
            ->allowedIncludes([
                AllowedInclude::relationship('subCategories'),
                AllowedInclude::relationship('attributeValues'),
            ])
            ->firstOrFail();

        return new AttributeResource($attribute);
    }
}
