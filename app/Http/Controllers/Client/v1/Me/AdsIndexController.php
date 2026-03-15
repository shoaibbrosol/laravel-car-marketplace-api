<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class AdsIndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) ($request->query('per_page', 20));

        $base = QueryBuilder::for(Post::class)
            ->with([
                'variant.vehicleModel.make',
                'featureMedia',
                'area.city',
                'area.city.province',
                'medias',
                'registeredCity',
                'registeredProvince',
            ])
            ->where('user_id', $user->id)
            ->allowedFilters([
                AllowedFilter::callback('status', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? $value
                        : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('status', array_map('strval', $values));
                }),

                AllowedFilter::callback('search', function (Builder $query, $value): void {
                    if (null === $value || '' === trim((string) $value)) {
                        return;
                    }
                    $term = trim((string) $value);
                    $termLike = '%' . $term . '%';
                    $isNumeric = ctype_digit($term);

                    $query->where(function (Builder $q) use ($term, $termLike, $isNumeric): void {
                        if ($isNumeric) {
                            $q->orWhere('id', (int) $term);
                        }
                        $q->orWhere('reference_id', 'like', $termLike)
                            ->orWhere('name', 'like', $termLike)
                            ->orWhereHas('variant', function (Builder $qv) use ($termLike): void {
                                $qv->where('name', 'like', $termLike)
                                    ->orWhereHas('vehicleModel', function (Builder $qm) use ($termLike): void {
                                        $qm->where('name', 'like', $termLike)
                                            ->orWhereHas('make', function (Builder $qmk) use ($termLike): void {
                                                $qmk->where('name', 'like', $termLike);
                                            });
                                    });
                            });
                    });
                }),
            ])
            ->allowedSorts(['created_at', 'price', 'year', 'mileage'])
            ->defaultSort('-created_at');

        $paginator = $base->paginate($perPage)->appends($request->query());
        $posts = $paginator->getCollection();
        $isAuthenticated = null !== $request->user();

        // Per-status counts for current user's ads
        $counts = [
            'active' => (int) Post::where('user_id', $user->id)->where('status', 'active')->count(),
            'pending' => (int) Post::where('user_id', $user->id)->where('status', 'pending')->count(),
            'cancelled' => (int) Post::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'draft' => (int) Post::where('user_id', $user->id)->where('status', 'non_active')->count(),
            'sold' => (int) Post::where('user_id', $user->id)->where('status', 'sold')->count(),
            'cancelled' => (int) Post::where('user_id', $user->id)->where('status', 'rejected')->count(),
        ];

        $data = $posts->map(function (Post $p) use ($isAuthenticated) {
            $variant = $p->variant;
            $model = optional($variant)->vehicleModel;
            $make = optional($model)->make;

            $result = [
                'id' => $p->id,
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
                'assembly' => $p->assembly,
                'description' => $p->description,
                'color_id' => $p->color_id,
                'area_id' => $p->area_id,
                'city_id' => $p->area?->city?->id,
                'city' => $p->area?->city?->name,
                'province' => $p->area?->city?->province?->name,
                'thumbnail' => optional($p->featureMedia)->path ?? $p->medias->first()?->path ?? null,
                'image_count' => $p->medias ? $p->medias->count() : 0,
                'updated_human' => $p->updated_at ? ('Updated ' . $p->updated_at->diffForHumans()) : null,
                'status' => $p->status,
                'ad_type' => $p->ad_type,
                'created_at' => $p->created_at,
                'is_auction' => (bool) ($p->auction_id || $p->auction_url),
                'is_inspection' => (bool) ($p->inspection_id || $p->inspection_url),
            ];

            if ($p->engine_type && 'electric' === mb_strtolower((string) $p->engine_type)) {
                $result['battery_capacity'] = $p->battery_capacity;
            } else {
                $result['engine_capacity'] = $p->engine_capacity;
            }

            if ($isAuthenticated) {
                $result['contact'] = [
                    'phone' => $p->show_my_number ? $p->phone_number : null,
                    'whatsapp' => $p->show_my_number ? $p->whatsapp_no : null,
                    'chat' => true,
                    'reveal_requires_verification' => $p->show_my_number,
                ];
            }

            return $result;
        })->values();

        return response()->json([
            'data' => $data,
            'counts' => $counts,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
