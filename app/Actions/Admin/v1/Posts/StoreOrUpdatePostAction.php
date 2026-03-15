<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Posts;

use App\Models\DescriptionTip;
use App\Models\Post;
use App\Models\PostAttributeValue;
use App\Models\SubscriptionProduct;
use App\Models\Variant;
use App\Models\VehicleModel;
use Carbon\Carbon;

final readonly class StoreOrUpdatePostAction
{
    /**
     * @param array<string,mixed> $payload
     * @return array{post: Post, message: string, status: int}
     */
    public function handle(array $payload): array
    {
        $postId = $payload['post_id'] ?? null;
        $attributes = $payload['attributes'] ?? [];
        $descriptionTipIds = array_filter((array) ($payload['description_tip_ids'] ?? []));
        $newDescriptionTips = (array) ($payload['description_tips'] ?? []);
        unset($payload['attributes'], $payload['post_id'], $payload['description_tip_ids'], $payload['description_tips']);

        // Derive from variant attributes first (seat_capacity, fuel_type, no_of_doors)
        if ( ! empty($payload['variant_id'])) {
            $variant = Variant::with(['variantAttributeValues.attribute', 'variantAttributeValues.attributeValue'])
                ->find((int) $payload['variant_id']);
            if ($variant) {
                $derived = $this->extractFromVariantAttributes($variant);
                foreach (['seat_capacity', 'fuel_type', 'no_of_doors'] as $k) {
                    if (isset($derived[$k]) && (null === ($payload[$k] ?? null) || '' === trim((string) ($payload[$k] ?? '')))) {
                        $payload[$k] = $derived[$k];
                    }
                }
            }
        }

        // Also try to extract seating capacity from incoming attributes payload
        $seatCapacity = $this->extractSeatCapacity($attributes);
        if (null !== $seatCapacity && (null === ($payload['seat_capacity'] ?? null) || '' === trim((string) ($payload['seat_capacity'] ?? '')))) {
            $payload['seat_capacity'] = (string) $seatCapacity;
        }

        if ($postId) {
            $post = Post::findOrFail((int) $postId);

            // Preserve or intelligently regenerate name on update
            $nameProvided = array_key_exists('name', $payload);
            $nameValue = $nameProvided ? (string) ($payload['name'] ?? '') : null;
            if ( ! $nameProvided || '' === trim((string) $nameValue)) {
                $computedName = $this->generatePostName([
                    'year' => $payload['year'] ?? $post->year,
                    'variant_id' => $payload['variant_id'] ?? $post->variant_id,
                    'model_id' => $payload['model_id'] ?? $post->model_id,
                ]);
                $payload['name'] = '' !== $computedName ? $computedName : ($post->name ?? 'Car for Sale');
            }

            if (isset($payload['phone_number']) && ! isset($payload['whatsapp_no'])) {
                $payload['whatsapp_no'] = $payload['phone_number'];
            }

            if ( ! empty($payload['phone_number']) || ! empty($payload['whatsapp_no'])) {
                $payload['last_status_changed_at'] = Carbon::now();
            }

            if ( ! empty($payload['post_type']) && 'normal' === $payload['post_type']) {
                $sub = SubscriptionProduct::query()
                    ->where('slug', 'normal_ads')
                    ->where('status', 'active')
                    ->first();
                if ($sub) {
                    $duration = $sub->duration;
                    $date = Carbon::now()->addDays((int) $duration)->format('Y-m-d');
                    $payload['status'] = 'active';
                    $payload['post_expiry_date'] = $date;
                }
            }

            $post->update($payload);

            activity()
                ->performedOn($post)
                ->causedBy(auth()->user())
                ->useLog('post_updated')
                ->withProperties(['method' => 'post_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has updated the post: ' . $post->title . ' (ID: ' . $post->id . ')');

            if ( ! empty($attributes)) {
                $this->syncAttributes($post, $attributes);
            }

            $this->syncDescriptionTips($post, $descriptionTipIds, $newDescriptionTips);

            return [
                'post' => $post->fresh(),
                'message' => 'Post updated successfully.',
                'status' => 200,
            ];
        }

        // Admin: user_id must be provided in payload; do not take from auth
        if (empty($payload['name'])) {
            $payload['name'] = $this->generatePostName($payload);
        }
        // Sensible defaults if not provided
        if (empty($payload['whatsapp_no'])) {
            $payload['whatsapp_no'] = $payload['phone_number'] ?? null;
        }

        if ( ! empty($payload['phone_number']) || ! empty($payload['whatsapp_no'])) {
            $payload['last_status_changed_at'] = Carbon::now();
        }

        if ( ! empty($payload['post_type']) && 'normal' === $payload['post_type']) {
            $sub = SubscriptionProduct::query()
                ->where('slug', 'normal_ads')
                ->where('status', 'active')
                ->first();
            if ($sub) {
                $duration = $sub->duration;
                $date = Carbon::now()->addDays((int) $duration)->format('Y-m-d');
                $payload['status'] = 'active';
                $payload['post_expiry_date'] = $date;
            }
        }

        $payload['status'] ??= 'active';
        $payload['last_status_changed_at'] ??= Carbon::now();
        $payload['ad_type'] ??= 'normal';
        $payload['seller_type'] ??= 'individual';
        $payload['is_active'] ??= true;
        $payload['show_my_number'] ??= true;
        $payload['post_expiry_date'] ??= Carbon::now()->addDays(30);

        $post = Post::create($payload);

        activity()
            ->performedOn($post)
            ->causedBy(auth()->user())
            ->useLog('post_created')
            ->withProperties(['method' => 'post_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' has created a new post: ' . $post->title . ' (ID: ' . $post->id . ')');

        if ( ! empty($attributes)) {
            $this->syncAttributes($post, $attributes);
        }

        $this->syncDescriptionTips($post, $descriptionTipIds, $newDescriptionTips);

        return [
            'post' => $post,
            'message' => 'Post created successfully.',
            'status' => 201,
        ];
    }

    /**
     * @param array<string,mixed> $data
     */
    private function generatePostName(array $data): string
    {
        $nameParts = [];
        if ( ! empty($data['year'])) {
            $nameParts[] = $data['year'];
        }
        if ( ! empty($data['variant_id'])) {
            $variant = Variant::with('vehicleModel.make')->find($data['variant_id']);
            if ($variant) {
                $nameParts[] = $variant->vehicleModel->make->name ?? '';
                $nameParts[] = $variant->vehicleModel->name ?? '';
                $nameParts[] = $variant->name ?? '';
            }
        } elseif ( ! empty($data['model_id'])) {
            $model = VehicleModel::with('make')->find($data['model_id']);
            if ($model) {
                $nameParts[] = $model->make->name ?? '';
                $nameParts[] = $model->name ?? '';
            }
        }
        $nameParts = array_filter($nameParts);
        $name = implode(' ', $nameParts);
        return $name ? $name . '' : '';
    }

    /**
     * @param array<int, array{id:int, attribue_value_ids?:array<int>|null, custum_value?:mixed}> $attributes
     */
    private function syncAttributes(Post $post, array $attributes): void
    {
        $post->attributeValues()->delete();

        foreach ($attributes as $attribute) {
            $attributeId = $attribute['id'];
            $valueIds = array_filter((array) ($attribute['attribue_value_ids'] ?? []));
            $customValue = $attribute['custum_value'] ?? null;

            foreach ($valueIds as $valId) {
                PostAttributeValue::create([
                    'post_id' => $post->id,
                    'attribute_id' => $attributeId,
                    'attribute_value_id' => (int) $valId,
                    'value' => null,
                ]);
            }
            if (null !== $customValue && '' !== $customValue) {
                PostAttributeValue::create([
                    'post_id' => $post->id,
                    'attribute_id' => $attributeId,
                    'attribute_value_id' => null,
                    'value' => (string) $customValue,
                ]);
            }
        }
    }

    /**
     * @param array<int, mixed> $descriptionTipIds
     * @param array<int, array{content?:mixed, content_name?:mixed}> $newDescriptionTips
     */
    private function syncDescriptionTips(Post $post, array $descriptionTipIds, array $newDescriptionTips): void
    {
        $createdIds = [];
        foreach ($newDescriptionTips as $tip) {
            $content = isset($tip['content']) ? trim((string) $tip['content']) : '';
            if ('' === $content) {
                continue;
            }

            $created = DescriptionTip::firstOrCreate(
                ['content' => $content],
                [
                    'content_name' => isset($tip['content_name']) ? (string) $tip['content_name'] : null,
                    'is_default' => false,
                    'is_active' => true,
                ],
            );

            $createdIds[] = $created->id;
        }

        $ids = array_values(array_unique(array_map('intval', array_merge($descriptionTipIds, $createdIds))));

        if ( ! empty($ids)) {
            $post->descriptionTips()->sync($ids);
            return;
        }

        if ( ! empty($descriptionTipIds) || ! empty($newDescriptionTips)) {
            $post->descriptionTips()->sync([]);
        }
    }

    /**
     * Extract seat_capacity, fuel_type, no_of_doors from Variant attribute values.
     * @return array{seat_capacity?:string, fuel_type?:string, no_of_doors?:string}
     */
    private function extractFromVariantAttributes(Variant $variant): array
    {
        $out = [];
        $values = $variant->variantAttributeValues ?? [];

        $doorSlugSet = ['number-of-doors', 'no-of-doors', 'no.-of-doors', 'doors'];
        $doorNameSet = ['number of doors', 'no of doors', 'doors'];
        $seatSlugSet = ['seating-capacity', 'seat-capacity', 'seats'];
        $seatNameSet = ['seating capacity', 'seat capacity', 'seats'];
        $fuelSlugSet = ['fuel-type', 'fuel'];
        $fuelNameSet = ['fuel type', 'fuel'];

        foreach ($values as $vav) {
            $attr = $vav->attribute;
            if ( ! $attr) {
                continue;
            }
            $name = mb_strtolower((string) ($attr->name ?? ''));
            $slug = mb_strtolower((string) ($attr->slug ?? ''));
            $val = null !== $vav->attributeValue ? ($vav->attributeValue->name ?? null) : ($vav->custom_value ?? null);
            if (null === $val || '' === trim((string) $val)) {
                continue;
            }

            if ( ! isset($out['fuel_type']) && (in_array($slug, $fuelSlugSet, true) || in_array($name, $fuelNameSet, true))) {
                $out['fuel_type'] = (string) $val;
                continue;
            }
            if ( ! isset($out['no_of_doors']) && (in_array($slug, $doorSlugSet, true) || in_array($name, $doorNameSet, true))) {
                $out['no_of_doors'] = (string) $val;
                continue;
            }
            if ( ! isset($out['seat_capacity']) && (in_array($slug, $seatSlugSet, true) || in_array($name, $seatNameSet, true))) {
                $out['seat_capacity'] = (string) $val;
                continue;
            }
        }

        return $out;
    }

    /**
     * Extract seating capacity from provided attributes array.
     * @param array<int, array{id:int, attribue_value_ids?:array<int>|null, custum_value?:mixed}> $attributes
     */
    private function extractSeatCapacity(array $attributes): ?string
    {
        if (empty($attributes)) {
            return null;
        }
        $attrIds = array_values(array_unique(array_map(fn($a) => (int) ($a['id'] ?? 0), $attributes)));
        if (empty($attrIds)) {
            return null;
        }
        $attrs = \App\Models\Attribute::query()
            ->whereIn('id', $attrIds)
            ->get(['id', 'name', 'slug'])
            ->keyBy('id');

        $seatSlugSet = ['seating-capacity', 'seat-capacity', 'seats'];
        $seatNameSet = ['seating capacity', 'seat capacity', 'seats'];

        foreach ($attributes as $a) {
            $id = (int) ($a['id'] ?? 0);
            $attr = $attrs->get($id);
            if ( ! $attr) {
                continue;
            }
            $name = mb_strtolower((string) ($attr->name ?? ''));
            $slug = mb_strtolower((string) ($attr->slug ?? ''));
            $isSeat = in_array($slug, $seatSlugSet, true) || in_array($name, $seatNameSet, true);
            if ( ! $isSeat) {
                continue;
            }

            $valIds = array_filter((array) ($a['attribue_value_ids'] ?? []));
            if ( ! empty($valIds)) {
                $val = \App\Models\AttributeValue::query()
                    ->whereIn('id', $valIds)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->value('name');
                if ($val) {
                    return (string) $val;
                }
            }

            $custom = $a['custum_value'] ?? null;
            if (null !== $custom && '' !== trim((string) $custom)) {
                return (string) $custom;
            }
        }

        return null;
    }
}
