<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;

final class UpdateAttributeDefaultAction
{
    public function execute(Attribute $attribute, bool $isDefault): bool
    {
        // return $attribute->update(['is_default' => $isDefault]);

        $updated = $attribute->update(['is_default' => $isDefault]);
        
        if ($updated) {
            
            activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_updated')
                ->withProperties([
                    'method' => $isDefault ? 'attribute_default_set' : 'attribute_default_unset', 
                    'status' => 'success'
                ])
                ->log(auth()->user()->name . ' has ' . ($isDefault ? 'set the attribute' : 'unset the attribute') . ' "' . $attribute->name . '" as default.');
        }

        return $updated;
    }
}
