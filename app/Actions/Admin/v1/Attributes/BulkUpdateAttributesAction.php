<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;
use App\Services\SortOrderService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class BulkUpdateAttributesAction
{
    /**
     * @param array<int,string|int> $ids
     * @param array<string,mixed> $fields
     * @return array{missing: array<int,string>, errors: array<int,array<string,mixed>>, updated_count: int}
     */
    public function handle(array $ids, array $fields): array
    {
        $attributes = Attribute::query()
            ->whereIn('id', $ids)
            ->get();

        $foundIndex = [];
        foreach ($attributes as $attr) {
            $foundIndex[(string) $attr->id] = true;
        }

        $missing = [];
        foreach ($ids as $token) {
            $key = (string) $token;
            if (!isset($foundIndex[$key])) {
                $missing[] = $key;
            }
        }

        $errors = [];
        $updatedCount = 0;

        if ($attributes->isEmpty()) {
            return [
                'missing' => empty($missing) ? array_map(fn($x) => (string)$x, $ids) : $missing,
                'errors' => $errors,
                'updated_count' => 0,
            ];
        }

        DB::beginTransaction();
        try {
            foreach ($attributes as $attribute) {
                $update = [];

                foreach (
                    [
                        'name',
                        'slug',
                        'input_type',
                        'field_length',
                        'type',
                        'section_type',
                        'engine_type_excluded',
                        'is_active',
                        'is_default',
                        'is_required',
                        'sort_order'
                    ] as $key
                ) {
                    if (array_key_exists($key, $fields)) {
                        $update[$key] = $fields[$key];
                    }
                }

                if (array_key_exists('name', $update) && !array_key_exists('slug', $update)) {
                    $update['slug'] = Str::slug((string) $update['name']);
                }

                if (array_key_exists('slug', $update) && $update['slug'] !== null) {
                    $update['slug'] = Str::slug((string) $update['slug']);
                }

                if (array_key_exists('name', $update) && $update['name'] !== null) {
                    $exists = Attribute::query()
                        ->where('name', (string) $update['name'])
                        ->where('id', '!=', $attribute->id)
                        ->exists();
                    if ($exists) {
                        $errors[] = [
                            'id' => $attribute->id,
                            'field' => 'name',
                            'message' => 'The name has already been taken.'
                        ];
                        continue;
                    }
                }

                if (array_key_exists('slug', $update) && $update['slug'] !== null) {
                    $exists = Attribute::query()
                        ->where('slug', (string) $update['slug'])
                        ->where('id', '!=', $attribute->id)
                        ->exists();
                    if ($exists) {
                        $errors[] = [
                            'id' => $attribute->id,
                            'field' => 'slug',
                            'message' => 'The slug has already been taken.'
                        ];
                        continue;
                    }
                }

                if (array_key_exists('sort_order', $update) && $update['sort_order'] !== null) {
                    $result = SortOrderService::handleSortOrder(Attribute::class, (int) $update['sort_order'], (int) ($attribute->sort_order ?? 0));
                    $update['sort_order'] = (int) ($result['newSortOrder'] ?? $update['sort_order']);
                }

                if (!empty($update)) {
                    $attribute->fill($update);
                    $attribute->save();
                    activity()
                        ->performedOn($attribute)
                        ->causedBy(auth()->user())
                        ->useLog('attribute_updated')
                        ->withProperties(['method' => 'attribute_updated', 'status' => 'success'])
                        ->log(auth()->user()->name . ' updated attribute ' . $attribute->name);
                    $updatedCount++;
                }

                if (array_key_exists('sub_category_id', $fields)) {
                    $subIds = (array) $fields['sub_category_id'];
                    if (count($subIds) > 0) {
                        $attribute->subCategories()->sync($subIds);
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            // bubble up as error entry
            $errors[] = [
                'id' => null,
                'field' => '*',
                'message' => 'Exception: ' . $e->getMessage(),
            ];
        }

        return [
            'missing' => $missing,
            'errors' => $errors,
            'updated_count' => $updatedCount,
        ];
    }
}
