<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

final class AdDetailController extends BaseController
{
    public function __invoke(Request $request, string $slugWithRef): JsonResponse
    {
        $authUser = $request->user();

        $include = collect(explode(',', (string) $request->query('include', '')))
            ->map(fn($s) => trim($s))
            ->filter()
            ->values();
        $includeInspection = $include->contains('inspection');
        $includeAuctionSheet = $include->contains('auctionSheet');

        $query = Post::with([
            'variant.vehicleModel.make',
            'variant.subCategory',
            'variant.variantAttributeValues.attribute',
            'variant.variantAttributeValues.attributeValue',
            'featureMedia',
            'media',
            'area.city.province',
            'registeredCity',
            'registeredProvince',
            'user',
            'engagement',
            'attributeValues.attribute',
            'attributeValues.attributeValue',
            'descriptionTips',
        ])
            ->when($includeInspection, fn($q) => $q->with([
                'inspection.reports.section',
                'inspection.reports.reportFields.field',
                'inspection.reports.reportFields.fieldOption',
            ]))
            ->when($includeAuctionSheet, fn($q) => $q->with('auctionSheet.medias'))
            ->whereNull('deleted_at');

        // Guests: only active and is_active ads
        // Logged-in: active and is_active ads OR own ads (any status/is_active)
        $query->where(function ($q) use ($authUser): void {
            if ($authUser) {
                $q->where(function ($qa): void {
                    $qa->where('status', 'active')
                        ->where('is_active', true);
                })
                    ->orWhere('user_id', $authUser->id);
            } else {
                $q->where('status', 'active')
                    ->where('is_active', true);
            }
        });
        try {
            $post = (clone $query)->where('slug', $slugWithRef)->first();
            if ( ! $post) {
                if (preg_match('/AD-[A-Z0-9]+$/i', $slugWithRef, $matches)) {  //AD-XXXXXX format
                    $query->where('reference_id', $matches[0]);
                } elseif (preg_match('/-(\d+)$/', $slugWithRef, $matches)) { //slug-ID format
                    $query->where('id', (int) $matches[1]);
                } else {
                    $query->where('slug', $slugWithRef);
                }

                $post = $query->firstOrFail();
            }
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'This Ad is no longer available',
                'data' => null,
            ], 404);
        }
        if (null !== $post->deleted_at) {
            return response()->json([
                'message' => 'This Ad is no longer available',
                'data' => null,
            ], 404);
        }

        // if ($post->post_expiry_date && $post->post_expiry_date->isPast()) {
        //     return response()->json([
        //         'message' => 'This Ad has expired',
        //         'data' => null,
        //     ], 410);
        // }

        DB::table('post_engagements')
            ->updateOrInsert(
                ['post_id' => $post->id],
                ['views' => DB::raw('views + 1'), 'updated_at' => now()],
            );

        $variant = $post->variant;
        $model = $variant?->vehicleModel;
        $make = $model?->make;
        $bodyType = $variant?->subCategory;

        $isLoggedIn = null !== $request->user();
        $inWishlist = false;
        if ($isLoggedIn) {
            $inWishlist = \App\Models\WishList::query()
                ->where('user_id', (int) $request->user()->id)
                ->where('post_id', (int) $post->id)
                ->exists();
        }

        $breadcrumb = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Used Cars', 'url' => '/used-cars'],
        ];

        if ($make) {
            $breadcrumb[] = ['label' => $make->name, 'url' => "/used-cars?make={$make->slug}"];
        }

        if ($model) {
            $breadcrumb[] = ['label' => $model->name, 'url' => "/used-cars?model={$model->slug}"];
        }

        if ($variant) {
            $breadcrumb[] = ['label' => $variant->name, 'url' => null];
        }

        $badges = [];
        if ($post->feature_expiry_date && $post->feature_expiry_date->isFuture()) {
            $badges[] = 'Featured';
        }

        $mediaGallery = $post->media->map(fn($media) => [
            'id' => $media->id,
            'url' => $media->path,
            'type' => $media->type,
            'name' => $media->name,
            'is_thumbnail' => (bool) $media->is_thumbnail,
        ])->values();

        $keyHighlights = [
            ['label' => 'Price', 'value' => 'PKR ' . number_format((float) $post->price)],
            ['label' => 'Model Year', 'value' => $post->year],
            ['label' => 'Mileage', 'value' => number_format((int) ($post->mileage ?? 0)) . ' km'],
            ['label' => 'Engine Type', 'value' => ucfirst($post->engine_type ?? 'N/A')],
        ];

        // Show Battery Capacity if Electric, otherwise Engine Capacity
        if ($post->engine_type && 'electric' === mb_strtolower($post->engine_type)) {
            $keyHighlights[] = [
                'label' => 'Battery Capacity',
                'value' => $post->battery_capacity ?? 'N/A',
            ];
        } else {
            $keyHighlights[] = [
                'label' => 'Engine Capacity',
                'value' => $post->engine_capacity ?? 'N/A',
            ];
        }

        $keyHighlights = array_merge($keyHighlights, [
            ['label' => 'Transmission', 'value' => ucfirst($post->transmission ?? 'N/A')],
            ['label' => 'Assembly', 'value' => ucfirst($post->assembly ?? 'N/A')],
            ['label' => 'Registration City', 'value' => $post->registeredCity?->name ?? 'N/A'],
            ['label' => 'Color', 'value' => $post->color?->name ?? 'N/A'],
            ['label' => 'Body Type', 'value' => $bodyType?->name ?? 'N/A'],
            ['label' => 'Ad Ref#', 'value' => $post->reference_id],
            ['label' => 'Last Updated', 'value' => $post->updated_at?->diffForHumans()],
        ]);
        $features = [];
        $postValues = $post->attributeValues;

        if ($postValues && $postValues->isNotEmpty()) {
            $postByAttribute = $postValues->groupBy(fn($v) => (string) ($v->attribute_id ?? ''));

            $items = $postByAttribute->map(function ($rows, string $attributeId) {
                $first = $rows->first();

                return [
                    'section' => empty($first?->attribute?->section_type) ? 'general' : $first->attribute->section_type,
                    'attribute' => $first?->attribute?->name ?? 'Other',
                    'values' => $rows
                        ->map(fn($v) => $v->attributeValue?->name ?? $v->value)
                        ->filter()
                        ->values()
                        ->all(),
                ];
            });

            $features = $items
                ->groupBy(fn($i) => $i['section'] ?? 'general')
                ->map(fn($sectionItems, $section) => [
                    'section' => $section,
                    'items' => $sectionItems
                        ->groupBy(fn($i) => $i['attribute'] ?? 'Other')
                        ->map(fn($attrItems, $attrName) => [
                            'attribute' => $attrName,
                            'values' => collect($attrItems)
                                ->flatMap(fn($i) => $i['values'] ?? [])
                                ->filter()
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ])
                ->values();
        }

        $sellerDetails = [
            'type' => ucfirst($post->seller_type ?? 'individual'),
            'name' => $post->user?->name ?? 'N/A',
            'location' => implode(', ', array_filter([
                $post->area?->name,
                $post->area?->city?->name,
            ])),
            'user_id' => $post->user_id,
            'member_since' => $post->user?->created_at?->format('M Y'),
        ];

        $contactActions = [];
        // Expose phone/WhatsApp without requiring auth, still respecting seller preference
        if ($post->show_my_number && $post->phone_number) {
            $contactActions[] = [
                'type' => 'phone',
                'label' => 'Show Number',
                'value' => $post->phone_number,
            ];
        }

        if ($post->whatsapp_no) {
            $message = urlencode("Hi, I'm interested in your {$make?->name} {$model?->name} listed on Wise Wheels (Ref: {$post->reference_id})");
            $contactActions[] = [
                'type' => 'whatsapp',
                'label' => 'WhatsApp',
                'value' => "https://wa.me/{$post->whatsapp_no}?text={$message}",
            ];
        }

        // Keep chat entry (may still require login in frontend)
        $contactActions[] = [
            'type' => 'chat',
            'label' => 'Chat',
            'value' => null,
        ];

        $verification = null;

        $engagementMetrics = null;
        if ($request->user() && ($request->user()->id === $post->user_id || $request->user()->is_admin)) {
            $engagementMetrics = [
                'total_views' => $post->engagement?->views ?? 0,
                'seller_contacts' => ($post->engagement?->calls ?? 0) + ($post->engagement?->messages ?? 0),
                'favorites_count' => 0,
            ];
        }

        $variantInfo = null;
        if ($variant) {
            $variantInfo = [
                'id' => $variant->id,
                'name' => $variant->name,
                'slug' => $variant->slug,
                'description' => $variant->description,
                'new_cars_link' => "/new-cars/{$make?->slug}/{$model?->slug}/{$variant->slug}",
            ];
        }

        $formatSimilar = function ($p) use ($isLoggedIn) {
            $variant = $p->variant;
            $model = optional($variant)->vehicleModel ?? $p->vehicleModel;
            $make = optional($model)->make;

            $result = [
                'id' => $p->id,
                'user_id' => $p->user_id,
                'slug' => $p->slug,
                'reference_id' => $p->reference_id,
                'url' => "/used-cars/{$p->slug}-{$p->reference_id}",
                'title' => $p->name ?? trim(implode(' ', array_filter([$make->name ?? null, $model->name ?? null]))),
                'title_full' => trim(implode(' ', array_filter([
                    $make->name ?? null,
                    $model->name ?? null,
                    $p->year ? (string) $p->year : null,
                    $variant->name ?? null,
                ]))),
                'make' => $make->name ?? null,
                'model' => $model->name ?? null,
                'year' => $p->year,
                'price' => $p->price ? (float) $p->price : null,
                'price_formatted' => $p->price ? ('PKR ' . number_format((int) $p->price)) : null,
                'mileage' => (int) $p->mileage,
                'transmission' => $p->transmission,
                'engine_type' => $p->engine_type,
                'engine_capacity' => $p->engine_capacity,
                'battery_capacity' => $p->battery_capacity,
                'assembly' => $p->assembly,
                'color_id' => $p->color_id,
                'area_id' => $p->area_id,
                'city_id' => $p->area?->city?->id,
                'city' => $p->area?->city?->name,
                'province' => $p->area?->city?->province?->name,
                'thumbnail' => optional($p->featureMedia)->path ?? $p->medias->first()?->path ?? null,
                'image_count' => $p->medias ? $p->medias->count() : 0,
                'updated_human' => $p->updated_at ? ('Updated ' . $p->updated_at->diffForHumans()) : null,
                'tags' => (function () use ($p) {
                    $tags = [];
                    if ($p->feature_expiry_date && $p->feature_expiry_date->isFuture()) {
                        $tags[] = 'Featured';
                    }
                    return $tags;
                })(),
                'favorite_supported' => true,
                'favorite_requires_login' => true,
                'created_at' => $p->created_at,
            ];

            if ($isLoggedIn) {
                $result['contact'] = [
                    'phone' => $p->show_my_number ? $p->phone_number : null,
                    'whatsapp' => $p->show_my_number ? $p->whatsapp_no : null,
                    'chat' => true,
                    'reveal_requires_verification' => $p->show_my_number,
                ];
            }

            return $result;
        };

        $limitSimilar = 2;
        $makeId = null;
        $modelId = null;
        $variantId = $variant?->id;
        if ($variant && $variant->vehicleModel) {
            $makeId = $variant->vehicleModel->make_id;
            $modelId = $variant->vehicleModel->id;
        } elseif ($post->vehicleModel) {
            $makeId = $post->vehicleModel->make_id;
            $modelId = $post->vehicleModel->id;
        }

        $similarQuery = Post::query()
            ->with([
                'variant.vehicleModel.make',
                'vehicleModel.make',
                'featureMedia',
                'medias',
                'area.city',
                'registeredCity',
                'registeredProvince',
                // 'inspection.reports.section',
                'auctionSheet.medias',
            ])
            ->where('id', '!=', $post->id)
            ->where('status', 'active')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->where(function ($q) use ($request, $makeId, $modelId, $variantId): void {
                if ($request->user()) {
                    $q->orWhere('user_id', $request->user()->id);
                }
                if ($makeId) {
                    $q->orWhereHas('variant.vehicleModel.make', function ($vq) use ($makeId): void {
                        $vq->where('id', $makeId);
                    })->orWhereHas('vehicleModel.make', function ($mq) use ($makeId): void {
                        $mq->where('id', $makeId);
                    });
                }
                if ($modelId) {
                    $q->orWhereHas('variant.vehicleModel', function ($vq) use ($modelId): void {
                        $vq->where('id', $modelId);
                    })->orWhereHas('vehicleModel', function ($mq) use ($modelId): void {
                        $mq->where('id', $modelId);
                    });
                }
                if ($variantId) {
                    $q->orWhere('variant_id', $variantId);
                }
            })
            // Priority: same variant first, then same make, then same model; then recency/featured
            ->orderByRaw('
                CASE 
                    WHEN variant_id = ? THEN 1
                    WHEN (SELECT m.make_id FROM models m WHERE m.id = posts.model_id) = ? THEN 2
                    WHEN model_id = ? THEN 3
                    ELSE 4
                END
            ', [
                $variantId ?? 0,
                $makeId ?? 0,
                $modelId ?? 0,
            ])
            ->orderBy('ad_type', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limitSimilar)
            ->get();

        $similarAds = $similarQuery->map($formatSimilar)->values();

        $inspectionPayload = null;
        // if ($includeInspection && $post->inspection) {
        //     $lead = $post->inspection;

        //     $sections = $lead->reports->map(function ($report) {
        //         $reportData = $report->toArray();
        //         $reportData['section'] = $report->section->toArray();
        //         $reportData['inspector_sub_group'] = $report->inspectorSubGroup ? $report->inspectorSubGroup->toArray() : null;
        //         $reportData['fields'] = $report->reportFields->map(function ($field) {
        //             $fieldData = $field->toArray();
        //             $fieldData['field'] = $field->field->toArray();
        //             $fieldData['field_option'] = $field->fieldOption ? $field->fieldOption->toArray() : null;
        //             return $fieldData;
        //         });
        //         return $reportData;
        //     })->sortBy('section.sort_order')->values();

        //     $inspectionPayload = [
        //         'lead' => $lead->toArray(),
        //         'sections' => $sections,
        //     ];
        // }

        $auctionSheetPayload = null;
        if ($includeAuctionSheet) {
            $sheet = $post->auctionSheet;
            $auctionSheetPayload = $sheet ? $sheet : null;
        }

        return response()->json([
            'data' => [
                'id' => $post->id,
                'user_id' => $post->user_id,
                'reference_id' => $post->reference_id,
                'slug' => $post->slug,
                'url' => "/used-cars/{$post->slug}-{$post->reference_id}",

                'auction_url' => $post->auction_url,
                'inspection_url' => $post->inspection_url,

                'breadcrumb' => $breadcrumb,

                'title' => $post->name ?? trim(implode(' ', array_filter([
                    $make?->name,
                    $model?->name,
                    $variant?->name,
                    $post->year,
                ]))),

                'price' => (float) $post->price,
                'price_formatted' => 'PKR ' . number_format((float) $post->price),

                'badges' => $badges,

                'media_gallery' => $mediaGallery,
                'media_count' => $mediaGallery->count(),

                'key_highlights' => $keyHighlights,

                'description' => $post->description,

                'features' => $features,

                'description_tips' => $post->descriptionTips?->map(fn($t) => [
                    'id' => $t->id,
                    'content' => $t->content,
                    'content_name' => $t->content_name,
                ])->values(),

                'variant_info' => $variantInfo,

                'verification' => $verification,

                'seller_details' => $sellerDetails,

                'contact_actions' => $contactActions,
                // Allow contacting without auth when seller allows showing number
                'can_contact' => ($post->show_my_number && ($post->phone_number || $post->whatsapp_no)) || $isLoggedIn,
                'requires_login' => false,
                'requires_verification' => false,

                // Direct contact numbers exposed only when can_contact is true and seller allows it
                'phone_number' => $post->show_my_number ? $post->phone_number : null,
                'whatsapp_no' => $post->show_my_number ? $post->whatsapp_no : null,

                // Location details
                'area' => $post->area?->name,
                'city' => $post->city?->name ?? $post->area?->city?->name,
                'province' => $post->area?->city?->province?->name,
                'registered_city' => $post->registeredCity?->name,
                'registered_province' => $post->registeredProvince?->name,

                // Favorites support (toggle only when logged in)
                'favorite_supported' => true,
                'favorite_requires_login' => true,
                'is_favorited' => $isLoggedIn ? $inWishlist : null,
                'in_wishlist' => $isLoggedIn ? $inWishlist : null,

                'engagement_metrics' => $engagementMetrics,

                'posted_at' => $post->created_at?->diffForHumans(),
                'updated_at' => $post->updated_at?->diffForHumans(),

                'similar_ads' => $similarAds,

                'seo' => [
                    'title' => "{$make?->name} {$model?->name} {$post->year} for Sale - {$post->reference_id}",
                    'description' => mb_substr($post->description ?? '', 0, 160),
                    'canonical' => "/used-cars/{$post->slug}-{$post->reference_id}",
                    'og_image' => $post->featureMedia?->path,
                ],

                'inspection' => $includeInspection ? $inspectionPayload : null,
                'auction_sheet' => $includeAuctionSheet ? $auctionSheetPayload : null,
            ],
            'message' => 'Ad details retrieved successfully',
        ]);
    }
}
