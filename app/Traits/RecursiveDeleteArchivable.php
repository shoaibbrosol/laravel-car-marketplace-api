<?php

namespace App\Traits;

use App\Models\DeletedModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait RecursiveDeleteArchivable
{
    /**
     * Soft delete model + children (recursive).
     */
    public function recursiveSoftDelete(): void
    {
        DB::transaction(function () {
            foreach ($this->getModelRelations() as $relationName) {
                foreach ($this->$relationName as $child) {
                    $child->recursiveSoftDelete();
                }
            }
            $this->delete(); // Soft delete
        });
    }

    /**
     * Force delete model + children (recursive).
     * Archives pivot rows for many-to-many too.
     */
    public function recursiveForceDelete(bool $archive = true, ?int $parentArchiveId = null): void
    {
        DB::transaction(function () use ($archive, $parentArchiveId) {
            $archiveId = null;

            if ($archive) {
                $archiveRow = $this->archiveModel($this, 'force', $parentArchiveId);
                $archiveId = $archiveRow->id;
            }

            foreach ($this->getModelRelations() as $relationName) {
                $relation = $this->$relationName();

                // Include soft-deleted related models if the related model uses SoftDeletes
                $relatedModel = $relation->getRelated();
                if (in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($relatedModel))) {
                    $relation = $relation->withTrashed();
                }

                $relatedModels = $relation->get();

                // belongsToMany → pivot handling
                // Use the same $relation instance to preserve withTrashed()
                if (method_exists($relation, 'getTable') && method_exists($relation, 'getForeignPivotKeyName')) {
                    foreach ($relatedModels as $child) {
                        if ($archive && $child instanceof Model) {
                            $this->archivePivot($relation, $child, $archiveId);
                        }
                    }
                } else {
                    // Normal child models (including polymorphic relations)
                    foreach ($relatedModels as $child) {
                        if ($child instanceof Model) {
                            $child->recursiveForceDelete($archive, $archiveId);
                        }
                    }
                }
            }

            $this->forceDelete();
        });
    }

    /**
     * Restore a model + children + pivot rows from archive.
     */
    public static function recursiveRestoreFromArchive(int $archiveId): ?Model
    {
        return DB::transaction(function () use ($archiveId) {
            $archived = DeletedModel::find($archiveId);
            if (!$archived) {
                return null;
            }

            $modelClass = $archived->original_type;
            $attributes = $archived->data ?? [];
            $pk = (new $modelClass)->getKeyName();
            $id = $archived->original_id;

            if (in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($modelClass))) {
                // Model supports soft deletes
                if ($existing = $modelClass::withTrashed()->find($id)) {
                    $existing->restore();
                    $existing->fill($attributes)->save();
                    $restored = $existing;
                } else {
                    $restored = new $modelClass();
                    $restored->forceFill($attributes);
                    $restored->{$pk} = $id;
                    $restored->incrementing = false;
                    $restored->exists = false;
                    $restored->save();
                    $restored->incrementing = true;
                }
            } else {
                // Model does NOT support soft deletes
                if ($existing = $modelClass::find($id)) {
                    $existing->fill($attributes)->save();
                    $restored = $existing;
                } else {
                    $restored = new $modelClass();
                    $restored->forceFill($attributes);
                    $restored->{$pk} = $id;
                    $restored->incrementing = false;
                    $restored->exists = false;
                    $restored->save();
                    $restored->incrementing = true;
                }
            }
            

            // Then restore children
            $children = DeletedModel::where('parent_id', $archived->id)->get();
            foreach ($children as $childArchive) {
                if ($childArchive->is_pivot) {
                    self::restorePivot($restored, $childArchive);
                } else {
                    self::recursiveRestoreFromArchive($childArchive->id);
                }
            }

            // Remove archive row once restored
            $archived->delete();

            return $restored;
        });
    }

    /**
     * Archive a pivot row.
     */
    protected function archivePivot($relation, $child, ?int $parentId): void
    {
        $pivotData = $child->pivot->getAttributes();

        DeletedModel::create([
            'original_type' => get_class($this), // parent model type
            'original_id'   => $this->getKey(),
            'parent_id'     => $parentId,
            'is_pivot'      => 1,
            'pivot_table'   => $relation->getTable(),
            'data'          => $pivotData, // full pivot row
            'deleted_mode'  => 'pivot',
            'deleted_at'    => now(),
        ]);
    }

    /**
     * Restore a pivot row.
     */
    protected static function restorePivot(Model $parent, DeletedModel $archived): void
    {
        
        $pivotData = $archived->data ?? [];
        $pivotTable = $archived->pivot_table;

        if ($pivotData && $pivotTable) {
            // Re-insert or update pivot row
            DB::table($pivotTable)->updateOrInsert(
                $pivotData, // match by FKs + any extras
                $pivotData  // set same values
            );
        }

        $archived->delete();
    }

    /**
     * Archive a model into deleted_models table.
     */
    protected function archiveModel(Model $model, string $mode = 'force', ?int $parentId = null): DeletedModel
    {
        return DeletedModel::create([
            'original_type' => get_class($model),
            'original_id'   => $model->getKey(),
            'parent_id'     => $parentId,
            'data'          => $model->getAttributes(),
            'deleted_mode'  => $mode,
            'deleted_at'    => now(),
            'is_pivot'      => false,
            'pivot_table'   => null,
        ]);
    }

    /**
     * Get relations to cascade (must be defined in each model).
     */
    protected function getModelRelations(): array
    {
        return property_exists($this, 'recursiveRelations') ? $this->recursiveRelations : [];
    }
}
