<?php 

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;

class SoftDeleteHelper
{
    public static function cascadeSoftDelete(Model $model, array $relations): void
    {
        foreach ($relations as $relation) {
            if (method_exists($model, $relation)) {
                $related = $model->{$relation}();

                // Only soft delete related models if they exist
                if (method_exists($related->getModel(), 'delete')) {
                    $relatedModels = $related->get();

                    foreach ($relatedModels as $relatedModel) {
                        if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($relatedModel))) {
                            $relatedModel->delete();
                        }
                    }
                }
            }
        }
    }
}
