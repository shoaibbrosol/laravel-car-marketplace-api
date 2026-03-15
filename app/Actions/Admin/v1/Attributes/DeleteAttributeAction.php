<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;
use Illuminate\Support\Facades\DB;

final readonly class DeleteAttributeAction
{
    public function handle(Attribute $attribute)
    {
        return DB::transaction(function () use ($attribute) {
            // Detach pivot relations
            $attribute->subCategories()->detach();

            // Soft delete related attribute values
            // They have SoftDeletes; using delete() will soft delete them
            // foreach ($attribute->attributeValues as $value) {
            //     $value->recursiveSoftDelete();
            // }

            // Soft delete the attribute itself
            return $attribute->recursiveSoftDelete();
        });
    }
}
