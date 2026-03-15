<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants\Attributes;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Variant;
use App\Models\VariantAttributeValue;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

final class UpsertVariantAttributesAction
{
    /**
     * @param array{attributes: array<int, array{attribute_id:int, value_ids:mixed, custom_value:mixed}>} $payload
     */
    public function handle(Variant $variant, array $payload): void
    {
        
        DB::transaction(function () use ($variant, $payload): void {
            $errors = [];
            $attributeIds = collect($payload['attributes'] ?? [])
                ->pluck('attribute_id')
                ->filter(fn ($id) => (int)$id > 0)
                ->map(fn ($id) => (int)$id)
                ->values();

            if ($attributeIds->isEmpty()) {
                return; // nothing to do
            }

            // Fetch all relevant attributes and verify they belong to the variant's sub-category
            $attributes = Attribute::query()
                ->whereIn('id', $attributeIds->all())
                ->where('is_active', true)
                ->whereExists(function ($q) use ($variant) {
                    // $q->from('sub_category_attributes as sca')
                    //     ->whereColumn('sca.attribute_id', 'attributes.id')
                    //     ->where('sca.sub_category_id', (int) $variant->sub_category_id);
                })
                ->get()
                ->keyBy('id');
            // preload attribute values for validation of select/multiselect
            $attributeValues = AttributeValue::query()
                ->whereIn('attribute_id', $attributeIds->all())
                ->get()
                ->groupBy('attribute_id');
            foreach ($payload['attributes'] as $row) {
                $attrId = (int) ($row['attribute_id'] ?? 0);
                if ($attrId <= 0) {
                    $errors['attributes'][] = "attribute_id is invalid";
                    continue;
                }
                /** @var Attribute|null $attribute */
                $attribute = $attributes->get($attrId);
                
                if (!$attribute) {
                    $errors["attributes.$attrId"] = "Attribute $attrId is not active or not allowed for this variant";
                    continue; // skip attributes not in sub-category or inactive
                }

                $inputType = (string) ($attribute->input_type ?? 'text');
                $valueIds = $row['value_ids'] ?? null;
                $custom = $row['custom_value'] ?? null;

                // checkbox → custom_value must be explicit '1' or '0'
                if ($inputType === 'checkbox') {
                    $raw = $custom ?? $valueIds;
                    $valueIds = null;
                    if ($raw === '1' || $raw === 1 || $raw === true || $raw === 'true' || $raw === 'on') {
                        $custom = '1';
                    } elseif ($raw === '0' || $raw === 0 || $raw === false || $raw === 'false' || $raw === 'off') {
                        $custom = '0';
                    } else {
                        $custom = null;
                    }
                    if ($custom === null) {
                        $errors["attributes.$attrId"] = "Checkbox attribute $attrId requires custom_value '1' or '0'";
                        continue;
                    }
                }

                // select/radio → single value id (must belong to the attribute); custom_value not allowed
                if (in_array($inputType, ['select','radio'], true)) {
                    // Disallow custom value for select/radio
                    if ($custom !== null && $custom !== '') {
                        $errors["attributes.$attrId"] = "Custom value is not allowed for $inputType attribute $attrId. Use attribute_value_id.";
                        continue;
                    }
                    $validIds = $attributeValues->get($attrId)?->pluck('id')->all() ?? [];

                    // Normalize to a single int
                    $first = null;
                    if (is_array($valueIds)) {
                        // Reject if more than one value is provided for select/radio
                        $normalized = collect($valueIds)->map(fn ($v) => (int) $v)->filter();
                        if ($normalized->count() > 1) {
                            $errors["attributes.$attrId"] = "Only one attribute_value_id is allowed for $inputType attribute $attrId";
                            continue;
                        }
                        $first = (int) (Arr::first($valueIds) ?? 0);
                    } elseif (isset($valueIds)) {
                        $first = (int) $valueIds;
                    }
                    $toInsert = collect([$first])->filter()->intersect($validIds);

                    // strict validation: if a value is provided but not valid, error out
                    if ($first !== null && $first > 0 && !in_array($first, $validIds, true)) {
                        $errors["attributes.$attrId"] = "Invalid attribute_value_id $first for attribute $attrId";
                        continue;
                    }

                    if ($attribute->is_required && $toInsert->isEmpty()) {
                        $errors["attributes.$attrId"] = "Valid selection required for attribute $attrId";
                        continue;
                    }
                    // If not required and nothing to insert, skip updating to avoid removing existing values
                    if (!$attribute->is_required && $toInsert->isEmpty()) {
                        continue;
                    }
                    // clear all existing rows for this attribute
                    VariantAttributeValue::query()
                        ->where('variant_id', $variant->id)
                        ->where('attribute_id', $attrId)
                        ->delete();

                    foreach ($toInsert as $valId) {
                        VariantAttributeValue::query()->create([
                            'variant_id' => $variant->id,
                            'attribute_id' => $attrId,
                            'attribute_value_id' => (int) $valId,
                            'custom_value' => null,
                        ]);
                    }
                    $this->logAudit($variant, $attribute);
                    continue;
                }

                // multiselect → multiple rows with attribute_value_id (each must belong to the attribute); custom_value not allowed
                if ($inputType === 'multiselect') {
                    // Disallow custom value for multiselect
                    if ($custom !== null && $custom !== '') {
                        $errors["attributes.$attrId"] = "Custom value is not allowed for multiselect attribute $attrId. Use value_ids array.";
                        continue;
                    }
                    $desired = collect(is_array($valueIds) ? $valueIds : [])
                        ->map(fn ($v) => (int) $v)
                        ->filter();
                    $valid = collect($attributeValues->get($attrId)?->pluck('id')->all() ?? []);
                    $toKeep = $desired->intersect($valid);

                    // strict validation: any invalid id should surface an error
                    $invalid = $desired->diff($valid);
                    if ($invalid->isNotEmpty()) {
                        $errors["attributes.$attrId"] = "Invalid attribute_value_id(s) " . implode(',', $invalid->all()) . " for attribute $attrId";
                        continue;
                    }

                    if ($attribute->is_required && $toKeep->isEmpty()) {
                        $errors["attributes.$attrId"] = "At least one selection required for multiselect attribute $attrId";
                        continue;
                    }
                    // If not required and nothing selected, skip updating to avoid removing existing values
                    if (!$attribute->is_required && $toKeep->isEmpty()) {
                        continue;
                    }

                    // clear current rows first
                    VariantAttributeValue::query()
                        ->where('variant_id', $variant->id)
                        ->where('attribute_id', $attrId)
                        ->delete();

                    foreach ($toKeep as $valId) {
                        VariantAttributeValue::query()->create([
                            'variant_id' => $variant->id,
                            'attribute_id' => $attrId,
                            'attribute_value_id' => (int) $valId,
                            'custom_value' => null,
                        ]);
                    }
                    $this->logAudit($variant, $attribute);
                    continue;
                }

                // text/textarea/number → custom_value with type and field_length validation
                if ($custom === null && $valueIds !== null && !in_array($inputType, ['text','textarea','number'], true)) {
                    $custom = is_array($valueIds) ? json_encode($valueIds) : (string) $valueIds;
                }
                if (in_array($inputType, ['text','textarea','number'], true)) {
                    // value_ids is NOT allowed for these types
                    if ($valueIds !== null && ($valueIds !== '' && !(is_array($valueIds) && empty($valueIds)))) {
                        $errors["attributes.$attrId"] = "attribute_value_id is not allowed for attribute $attrId of type $inputType";
                        continue;
                    }
                    // required check
                    if ($attribute->is_required && ($custom === null || $custom === '')) {
                        $errors["attributes.$attrId"] = "Value required for attribute $attrId";
                        continue;
                    }
                    // type checks
                    if (in_array($inputType, ['text','textarea'], true) && $custom !== null) {
                        if (is_array($custom) || is_object($custom)) {
                            $errors["attributes.$attrId"] = "Custom value must be a string for attribute $attrId";
                            continue;
                        }
                        $custom = (string) $custom;
                    }
                    // numeric validation for number
                    if ($inputType === 'number' && $custom !== null && $custom !== '') {
                        if (!is_numeric($custom)) {
                            $errors["attributes.$attrId"] = "Numeric value required for attribute $attrId";
                            continue;
                        }
                        // cast to string to store consistently
                        $custom = (string) $custom;
                    }
                    // field_length validation (max characters)
                    $maxLen = (int) ($attribute->field_length ?? 0);
                    if ($maxLen > 0 && $custom !== null) {
                        if (mb_strlen((string) $custom) > $maxLen) {
                            $errors["attributes.$attrId"] = "Value exceeds maximum length of $maxLen for attribute $attrId";
                            continue;
                        }
                    }
                }

                // For text/textarea/number: if not required and empty, skip updating to preserve existing value
                if (in_array($inputType, ['text','textarea','number'], true) && !$attribute->is_required && ($custom === null || $custom === '')) {
                    continue;
                }

                // clear existing rows and insert one with custom_value
                VariantAttributeValue::query()
                    ->where('variant_id', $variant->id)
                    ->where('attribute_id', $attrId)
                    ->delete();
                VariantAttributeValue::query()->create([
                    'variant_id' => $variant->id,
                    'attribute_id' => $attrId,
                    'attribute_value_id' => null,
                    'custom_value' => $custom !== null ? (string) $custom : null,
                ]);
                $this->logAudit($variant, $attribute);
            }

            if (!empty($errors)) {
                throw ValidationException::withMessages($errors);
            }
        });
    }

    private function logAudit(Variant $variant, Attribute $attribute): void
    {
        try {
            $user = auth()->user();
            $name = $user?->name ?? 'system';
            $id = $user?->id ?? 0;
            Log::info(sprintf('%s:%s updated attribute %s for variant %d at %s', $name, (string)$id, $attribute->name, $variant->id, now()->toDateTimeString()));
        } catch (Throwable) {
            // no-op
        }
    }
}
