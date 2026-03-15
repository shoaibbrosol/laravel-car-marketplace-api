<?php

namespace App\Observers\Admin\v1;

use App\Models\SubCategory;
use App\Helpers\SoftDeleteHelper;

class SubCategoryObserver
{
    public function creating(SubCategory $subcategroy): void
    {
        logger('Creating SubCategory');
    }

    public function created(SubCategory $subcategroy): void
    {
        logger('SubCategory Created', ['id' => $subcategroy->id]);
    }

    public function updating(SubCategory $subcategroy): void
    {
        logger('Updating Data SubCategory ID: ' . $subcategroy->id);
    }

    public function updated(SubCategory $subcategroy): void
    {
        logger('SubCategory Updated: '. $subcategroy->id);
    }

    public function deleting(SubCategory $subcategroy): void
    {
        logger('Deleting SubCategory: ' . $subcategroy->id);
    }

    public function deleted(SubCategory $subcategroy): void
    {
        logger('SubCategory Deleted: ' . $subcategroy->id);

        $relations = $subcategroy->getAutoDeleteRelations();
        SoftDeleteHelper::cascadeSoftDelete($subcategroy, $relations);
    }

    public function restored(SubCategory $subcategroy): void
    {
        logger('SubCategory Restored: ' . $subcategroy->id);
    }

    public function forceDeleted(SubCategory $subcategroy): void
    {
        logger('SubCategory Force Deleted: ' . $subcategroy->id);
    }
}
