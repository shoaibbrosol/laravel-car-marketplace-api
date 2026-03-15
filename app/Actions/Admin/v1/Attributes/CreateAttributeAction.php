<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;
use App\Models\SubCategory;
use App\Http\Payloads\Admin\v1\Attributes\CreateAttributePayload;
use Illuminate\Support\Facades\DB;

final readonly class CreateAttributeAction
{
    public function handle(CreateAttributePayload $payload): ?Attribute
    {
            $attribute = Attribute::create($payload->toAttributeArray());
            $attribute->subCategories()->syncWithoutDetaching($payload->subCategoryIds);
            activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_created')
                ->withProperties(['method' => 'attribute_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created attribute ' . $attribute->name);
            return $attribute;
    }
}
