<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Models\Attribute;
use Illuminate\Http\JsonResponse;

final class DeleteConfirmationController
{
    /**
     * Return confirmation popup content for deleting an attribute.
     */
    public function __invoke(Attribute $attribute): JsonResponse
    {
        $title = 'Delete Attribute?';
        $message = sprintf(
            'Are you sure you want to delete %s? Associated %s will also be deleted.',
            $attribute->name,
            implode(', ', (new Attribute())->getAutoDeleteRelations())  
        );

        return response()->json([
            'title' => $title,
            'message' => $message,
            'attribute_id' => $attribute->id,
            'attribute_name' => $attribute->name,
        ]);
    }
}
