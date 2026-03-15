<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Models\Attribute;
use App\Models\SubCategory;
use Illuminate\Support\Str;

final readonly class UpdateAttributeAction
{
    /**
     * @param array<string,mixed> $payload
     */
    public function handle(Attribute $attribute, array $payload): Attribute
    {
        // Normalize keys to match DB columns
        $map = [
            'mark_as' => 'type',
            'group' => 'section_type',
            'engine_type' => 'engine_type_excluded',
        ];
        foreach ($map as $from => $to) {
            if (array_key_exists($from, $payload)) {
                $payload[$to] = $payload[$from];
                unset($payload[$from]);
            }
        }

        // If slug provided explicitly, sanitize and use it; otherwise recompute when related fields change
        if (array_key_exists('slug', $payload)) {
            $payload['slug'] = Str::slug((string) $payload['slug']);
        } elseif (array_key_exists('name', $payload) || array_key_exists('section_type', $payload) || array_key_exists('engine_type_excluded', $payload)) {
            $name = $payload['name'] ?? $attribute->name;
            $section = $payload['section_type'] ?? $attribute->section_type;
            $engine = $payload['engine_type_excluded'] ?? $attribute->engine_type_excluded;
            $payload['slug'] = Str::slug($name.'-'.$section.'-'.$engine);
        }

        // Extract sub_category_ids if present to sync many-to-many after saving
        $subCategoryIds = null;
        if (array_key_exists('sub_category_ids', $payload)) {
            $raw = (array) $payload['sub_category_ids'];
            // Validate existence and normalize to ints
            $subCategoryIds = SubCategory::query()->whereIn('id', $raw)->pluck('id')->all();
            unset($payload['sub_category_ids']);
        }

        $attribute->fill($payload);
        $attribute->save();

        if (is_array($subCategoryIds)) {
            // Sync to exactly match provided IDs on update
            $attribute->subCategories()->sync($subCategoryIds);
        }

        activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_updated')
                ->withProperties(['method' => 'attribute_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated attribute ' . $attribute->name);

        return $attribute->refresh();
    }
}
