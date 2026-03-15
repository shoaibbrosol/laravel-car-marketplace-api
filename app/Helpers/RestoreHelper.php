<?php 

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;

class RestoreHelper
{
    public static function cascadeRestore(Model $model, array $relations): void
    {
        foreach ($relations as $relation) {
            if (method_exists($model, $relation)) {
                $related = $model->{$relation}()->withTrashed()->get();

                foreach ($related as $relatedModel) {
                    if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($relatedModel))) {
                        $relatedModel->restore();
                    }
                }
            }
        }
    }
}
