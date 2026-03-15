<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\UsedCars;

use App\Models\DescriptionTip;
use App\Models\Post;
use App\Models\PostAttributeValue;
use App\Models\SubscriptionProduct;
use App\Models\Variant;
use App\Models\VehicleModel;
use App\Services\GenericEmail;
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

        // Do not auto-generate name here; handle separately for create vs update

        // Derive from variant attributes first (seat_capacity, fuel_type, no_of_doors)
        if ( ! empty($payload['variant_id'])) {
            $variant = Variant::with(['variantAttributeValues.attribute','variantAttributeValues.attributeValue'])
                ->find((int) $payload['variant_id']);
            if ($variant) {
                $derived = $this->extractFromVariantAttributes($variant);
                foreach (['seat_capacity','fuel_type','no_of_doors'] as $k) {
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
                // Merge incoming fields with existing to compute a stable name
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
            // If contact is provided on update, activate the post
            if ( ! empty($payload['phone_number']) || ! empty($payload['whatsapp_no'])) {
                $payload['last_status_changed_at'] = Carbon::now();
            }
            if (!empty($payload['post_type']) && $payload['post_type'] =='normal'){
                $sub = SubscriptionProduct::where('slug','normal_ads')->where('status','active')->first();
                if ($sub){
                    $duration = $sub->duration;
                    $date = Carbon::now()->addDays($duration)->format('Y-m-d');
                    $payload['status'] = 'active';
                    $payload['post_expiry_date'] = $date;
                }
            }
            $post->update($payload);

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

        $payload['user_id'] ??= auth()->id();
        if (empty($payload['name'])) {
            $payload['name'] = $this->generatePostName($payload);
        }
        if (empty($payload['whatsapp_no'])) {
            $payload['whatsapp_no'] = $payload['phone_number'] ?? null;
        }
        // If contact is provided on create, activate the post; otherwise keep pending
        if ( ! empty($payload['phone_number']) || ! empty($payload['whatsapp_no'])) {
            $payload['last_status_changed_at'] = Carbon::now();
            $user = auth()->user();
            if ($user) {
                if ($user->email) {
                    $emailData = [
                        'name' => $user->name,
                        'email' => $user->email,
                    ];

                    new GenericEmail(
                        $user->email,
                        'Post Ad - Post Add Created',
                        'emails.post_ad.post_ad_created',
                        $emailData,
                    );
                    GenericEmail::sendEmail();
                }
            }
        }

        $payload['ad_type'] = 'normal';
        $payload['seller_type'] ??= 'individual';
        $payload['is_active'] = true;
        $payload['show_my_number'] ??= true;
        $payload['post_expiry_date'] = Carbon::now()->addDays(30);


        $post = Post::create($payload);

        activity()
            ->performedOn($post)
            ->causedBy(auth()->user())
            ->useLog('post_created')
            ->withProperties(['method' => 'post_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' has created a post for used cars titled ' . $post->name);

        if ( ! empty($attributes)) {
            $this->syncAttributes($post, $attributes);
        }

        $this->syncDescriptionTips($post, $descriptionTipIds, $newDescriptionTips);

        return [
            'post' => $post,
            'message' => 'Post created successfully. It will be reviewed and activated soon.',
            'status' => 201,
        ];
    }

    /**
     * @param array<string,mixed> $data
     */
    private function generatePostName(array $data): string
    {
        $name = '';
        $year = isset($data['year']) ? (string) $data['year'] : '';
        $nameParts = [];
        if (isset($data['variant_id'])) {
            $variant = Variant::with('vehicleModel.make')->find($data['variant_id']);
            if ($variant) {
                $name =  $variant?->vehicleModel?->make?->name . ' ' . $variant?->vehicleModel?->name . ' ' . trim((string) ($variant->name ?? '')) . ' ' . $year;
            }
        } else {
            $model = null;
            // Priority 1: explicit model_id
            if (isset($data['model_id'])) {
                $model = VehicleModel::with('make')->find($data['model_id']);
                if ($model) {
                    $name =  $model->make->name . ' ' . trim((string) ($model->name ?? '')) . ' ' . $year;
                }
            }
        }

        return $name;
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

        // Align with Filters API naming/slug sets
        $doorSlugSet = ['number-of-doors','no-of-doors','no.-of-doors','doors'];
        $doorNameSet = ['number of doors','no of doors','doors'];
        $seatSlugSet = ['seating-capacity','seat-capacity','seats'];
        $seatNameSet = ['seating capacity','seat capacity','seats'];
        $fuelSlugSet = ['fuel-type','fuel'];
        $fuelNameSet = ['fuel type','fuel'];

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
            ->get(['id','name','slug'])
            ->keyBy('id');
        $seatSlugSet = ['seating-capacity','seat-capacity','seats'];
        $seatNameSet = ['seating capacity','seat capacity','seats'];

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
