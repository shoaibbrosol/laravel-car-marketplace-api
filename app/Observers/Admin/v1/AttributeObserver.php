<?php

namespace App\Observers\Admin\v1;

use App\Models\Attribute;
use App\Helpers\SoftDeleteHelper;
use Illuminate\Support\Facades\Auth;

class AttributeObserver
{
    public function creating(Attribute $attribute): void
    {
    }

    public function created(Attribute $attribute): void
    {
    }

    public function updating(Attribute $attribute): void
    {
    }

    public function updated(Attribute $attribute): void
    {
    }

    public function deleting(Attribute $attribute): void
    {
        $attribute->subCategories()->detach();
    }

    public function deleted(Attribute $attribute): void
    {
        // Audit log as per ticket format
        $user = Auth::user();
        $roleNames = $user?->getRoleNames()->implode(', ') ?? 'N/A';
        $timestamp = now()->toDateTimeString();
        logger()->info(sprintf(
            '%s having %s deleted attributes (IDs: %s) at %s',
            $user?->name ?? 'System',
            $roleNames,
            (string) $attribute->id,
            $timestamp
        ));

        // Soft delete related models that support SoftDeletes
        SoftDeleteHelper::cascadeSoftDelete($attribute, [
            'attributeValues',
        ]);
    }

    public function restored(Attribute $attribute): void
    {
        logger('Attribute Restored: ' . $attribute->id);
    }

    public function forceDeleted(Attribute $attribute): void
    {
        logger('Attribute Force Deleted: ' . $attribute->id);
    }
}

