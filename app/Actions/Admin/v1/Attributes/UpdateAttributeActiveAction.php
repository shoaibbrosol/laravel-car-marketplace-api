<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;

final class UpdateAttributeActiveAction
{
    public function execute(Attribute $attribute, bool $isActive): bool
    {
        // return $attribute->update(['is_active' => $isActive]);

        $updated = $attribute->update(['is_active' => $isActive]);

        if ($updated) {
            
            activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_updated')
                ->withProperties([
                    'method' => $isActive ? 'attribute_activated' : 'attribute_deactivated', 
                    'status' => 'success'
                ])
                ->log(auth()->user()->name . ' has ' . ($isActive ? 'activated' : 'deactivated') . ' the attribute: ' . $attribute->name . '.');

        }
        
        return $updated;
    }
}
