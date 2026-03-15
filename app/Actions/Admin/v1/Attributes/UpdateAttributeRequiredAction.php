<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;

final class UpdateAttributeRequiredAction
{
    public function execute(Attribute $attribute, bool $isRequired): bool
    {
        // return $attribute->update(['is_required' => $isRequired]);

        $updated = $attribute->update(['is_required' => $isRequired]);


        if ($updated) {
            
            activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_updated')
                ->withProperties([
                    'method' => $isRequired ? 'attribute_required_set' : 'attribute_required_unset', 
                    'status' => 'success'
                ])
                ->log(auth()->user()->name . ' has ' . ($isRequired ? 'set the attribute' : 'unset the attribute') . ' "' . $attribute->name . '" as required.');

        }
        return $updated;
    }
}
