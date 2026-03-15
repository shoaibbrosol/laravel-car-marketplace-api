<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\City;
use App\Models\Post;
use App\Models\Province;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class SearchController extends BaseController
{
    public function __invoke(Request $request)
    {
        $perPage = (int) ($request->query('per_page', 20));

        $filters = (array) $request->query('filter', []);
        $includeDealer = array_key_exists('user_id', $filters) && null !== $filters['user_id'] && '' !== (string) $filters['user_id'];

        $dealer = null;
        if ($includeDealer) {
            $raw = $filters['user_id'];
            $dealerUserId = null;
            if (is_array($raw)) {
                $dealerUserId = (int) ($raw[0] ?? 0);
            } else {
                $parts = array_values(array_filter(array_map('trim', explode(',', (string) $raw)), static fn($v) => '' !== $v));
                $dealerUserId = (int) ($parts[0] ?? 0);
            }

            if ($dealerUserId > 0) {
                $u = User::query()
                    ->with(['area','city', 'province', 'country', 'medias'])
                    ->whereKey($dealerUserId)
                    ->first();

                $logo = null;
                if ($u && $u->relationLoaded('medias')) {
                    $logo = $u->medias
                        ?->sortByDesc(static fn($m) => (int) ($m->is_thumbnail ?? 0))
                        ?->sortBy(static fn($m) => (int) ($m->sort_order ?? 0))
                        ?->first();
                }

                $dealer = $u ? [
                    'id' => (int) $u->id,
                    'name' => (string) ($u->name ?? ''),
                    'slogan' => $u->slogan,
                    'email' => $u->email,
                    'phone_number' => $u->phone_number,
                    'seller_type' => $u->seller_type,
                    'address' => [
                        'street_address' => $u->street_address,
                        'area' => $u->relationLoaded('area') ? $u->area?->name : null,
                        'city' => $u->relationLoaded('city') ? $u->city?->name : null,
                        'province' => $u->relationLoaded('province') ? $u->province?->name : null,
                        'country' => $u->relationLoaded('country') ? $u->country?->name : null,
                    ],
                    'logo' => $logo?->path,
                ] : null;
            }
        }

        $base = QueryBuilder::for(Post::class)
            ->with([
                'variant.vehicleModel.make',
                'featureMedia',
                'area.city',
                'area.city.province',
                'medias',
                'city',
                'registeredCity',
                'registeredProvince',
                'subscriptionEntitlement.subscription',
            ])
            ->where('status', 'active')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->where('post_expiry_date', '>=', now())
            ->where(function ($query): void {
                $query
                    // Case 1: posts without entitlement → always visible
                    ->whereNull('subscription_entitlement_id')

                    // Case 2: posts with entitlement → post owner must have active plan
                    ->orWhereHas('subscriptionEntitlement.subscription.plan', function ($q): void {
                        $q->where('status', Subscription::STATUS_ACTIVE)
                            ->whereColumn('subscriptions.user_id', 'posts.user_id');
                    });
            })
            ->allowedFilters([
                // user_id (exact)
                AllowedFilter::callback('user_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map('intval', $value), static fn($v) => 0 !== $v))
                        : array_values(array_filter(array_map('intval', explode(',', (string) $value)), static fn($v) => 0 !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('user_id', $values);
                }),
                // make (slug)
                AllowedFilter::callback('make', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('variant.vehicleModel.make', function ($q) use ($values): void {
                        $q->whereIn('slug', array_map('strval', $values))->where('is_active', true);
                    });
                }),
                // model: accepts model or make names/slugs (comma-separated), e.g., filter[model]=toyota,corolla
                AllowedFilter::callback('model', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }

                    $query->where(function ($q) use ($values): void {
                        // Match by vehicle model (slug or name)
                        $q->whereHas('variant.vehicleModel', function ($q2) use ($values): void {
                            $q2->where(function ($qq) use ($values): void {
                                $qq->whereIn('slug', array_map('strval', $values))
                                    ->orWhereIn('name', array_map('strval', $values));
                            })->where('is_active', true);
                        })
                            // Direct model relation fallback
                            ->orWhereHas('vehicleModel', function ($q3) use ($values): void {
                                $q3->where(function ($qq) use ($values): void {
                                    $qq->whereIn('slug', array_map('strval', $values))
                                        ->orWhereIn('name', array_map('strval', $values));
                                })->where('is_active', true);
                            })
                            // Match by make (slug or name) as convenience when user passes make in model filter
                            ->orWhereHas('variant.vehicleModel.make', function ($q4) use ($values): void {
                                $q4->where(function ($qq) use ($values): void {
                                    $qq->whereIn('slug', array_map('strval', $values))
                                        ->orWhereIn('name', array_map('strval', $values));
                                })->where('is_active', true);
                            })
                            ->orWhereHas('vehicleModel.make', function ($q5) use ($values): void {
                                $q5->where(function ($qq) use ($values): void {
                                    $qq->whereIn('slug', array_map('strval', $values))
                                        ->orWhereIn('name', array_map('strval', $values));
                                })->where('is_active', true);
                            });
                    });
                }),
                // model_id (exact)
                AllowedFilter::callback('model_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('model_id', $values);
                }),
                // variant_id (exact)
                AllowedFilter::callback('variant_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('variant_id', $values);
                }),
                // keyword (partial search across title/desc and make/model/variant names and year tokens)
                AllowedFilter::callback('search', function (Builder $query, $value): void {
                    if (null === $value) {
                        return;
                    }
                    $term = trim((string) $value);
                    if ('' === $term) {
                        return;
                    }

                    $tokens = array_values(array_filter(preg_split('/\s+/', $term) ?: [], static fn($t) => '' !== $t));
                    $query->where(function (Builder $q) use ($tokens): void {
                        foreach ($tokens as $t) {
                            $token = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $t);
                            $q->where('name', 'like', '%' . $token . '%');
                        }
                    });
                }),
                // price range
                AllowedFilter::callback('price_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('price', '>=', (float) $value);
                }),
                AllowedFilter::callback('price_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('price', '<=', (float) $value);
                }),
                // year range
                AllowedFilter::callback('year_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('year', '>=', (int) $value);
                }),
                AllowedFilter::callback('year_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('year', '<=', (int) $value);
                }),
                // year (multi-select, comma-separated)
                AllowedFilter::callback('year', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('year', $values);
                }),
                // mileage range
                AllowedFilter::callback('mileage_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('mileage', '>=', (int) $value);
                }),
                AllowedFilter::callback('mileage_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('mileage', '<=', (int) $value);
                }),
                // engine capacity range (ensure numeric comparison via CAST)
                AllowedFilter::callback('engine_capacity_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $min = (int) $value;
                    $query->whereNotNull('engine_capacity')
                        ->whereRaw('CAST(engine_capacity AS UNSIGNED) >= ?', [$min]);
                }),
                AllowedFilter::callback('engine_capacity_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $max = (int) $value;
                    $query->whereNotNull('engine_capacity')
                        ->whereRaw('CAST(engine_capacity AS UNSIGNED) <= ?', [$max]);
                }),
                // battery capacity range (ensure numeric comparison via CAST)
                AllowedFilter::callback('battery_capacity_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $min = (int) $value;
                    $query->whereNotNull('battery_capacity')
                        ->whereRaw('CAST(battery_capacity AS UNSIGNED) >= ?', [$min]);
                }),
                AllowedFilter::callback('battery_capacity_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $max = (int) $value;
                    $query->whereNotNull('battery_capacity')
                        ->whereRaw('CAST(battery_capacity AS UNSIGNED) <= ?', [$max]);
                }),
                // seat capacity (string exact)
                AllowedFilter::callback('seat_capacity', function (Builder $query, $value): void {
                    if (null === $value || '' === trim((string) $value)) {
                        return;
                    }
                    $query->where('seat_capacity', (string) $value);
                }),
                // seat capacity multi (string IN)
                AllowedFilter::callback('seat_capacity_in', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('seat_capacity', $values);
                }),
                // minimum numeric seats (casts string to unsigned for numeric comparison)
                AllowedFilter::callback('seat_capacity_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $min = (int) $value;
                    $query->whereRaw('CAST(seat_capacity AS UNSIGNED) >= ?', [$min]);
                }),
                // number of doors
                AllowedFilter::callback('no_of_doors', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('no_of_doors', (int) $value);
                }),
                // area id
                AllowedFilter::callback('area_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('area_id', $values);
                }),
                // city id: prefer direct posts.city_id, fallback to area->city_id
                AllowedFilter::callback('city_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->where(function ($q) use ($values): void {
                        $q->whereIn('city_id', $values)
                            ->orWhereHas('area', function ($qa) use ($values): void {
                                $qa->whereIn('city_id', $values);
                            });
                    });
                }),
                // province ids via area -> city -> province_id
                AllowedFilter::callback('province_ids', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('area.city', function ($q) use ($values): void {
                        $q->whereIn('province_id', $values);
                    });
                }),
                // registered city (slug) - if a city is provided, also include ads registered in that city's province
                AllowedFilter::callback('registered_city', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $citySlugs = array_map('strval', $values);
                    // Find provinces for provided city slugs
                    $provinceIds = City::query()
                        ->whereIn('slug', $citySlugs)
                        ->pluck('province_id')
                        ->filter()
                        ->unique()
                        ->values();
                    $provinceSlugs = [];
                    if ($provinceIds->isNotEmpty()) {
                        $provinceSlugs = Province::query()
                            ->whereIn('id', $provinceIds)
                            ->pluck('slug')
                            ->map('strval')
                            ->all();
                    }

                    $query->where(function ($q) use ($citySlugs, $provinceSlugs): void {
                        $q->whereHas('registeredCity', function ($qc) use ($citySlugs): void {
                            $qc->whereIn('slug', $citySlugs)->where('is_active', true);
                        });
                        if ( ! empty($provinceSlugs)) {
                            $q->orWhereHas('registeredProvince', function ($qp) use ($provinceSlugs): void {
                                $qp->whereIn('slug', $provinceSlugs)->where('is_active', true);
                            });
                        }
                    });
                }),
                // registered city id: include ads registered in the city's province as well
                AllowedFilter::callback('registered_city_id', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    // Resolve province ids for given city ids
                    $provinceIds = City::query()
                        ->whereIn('id', $values)
                        ->pluck('province_id')
                        ->filter()
                        ->unique()
                        ->values()
                        ->all();

                    $query->where(function ($q) use ($values, $provinceIds): void {
                        $q->whereIn('registered_city_id', $values);
                        if ( ! empty($provinceIds)) {
                            $q->orWhereIn('registered_province_id', $provinceIds);
                        }
                    });
                }),
                // registered province (slug)
                AllowedFilter::callback('registered_province', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('registeredProvince', function ($q) use ($values): void {
                        $q->whereIn('slug', array_map('strval', $values))->where('is_active', true);
                    });
                }),
                // registered province ids
                AllowedFilter::callback('registered_province_ids', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('intval', explode(',', (string) $value)), fn($v) => 0 !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('registered_province_id', $values);
                }),
                // registered status (unregistered)
                AllowedFilter::callback('registered_status', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $val = mb_strtolower((string) $value);
                    if ('unregistered' === $val) {
                        $query->whereNull('registered_city_id');
                    }
                }),
                // color_ids -> filter by posts.color_id
                AllowedFilter::callback('color_ids', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $ids = is_array($value)
                        ? $value
                        : array_filter(
                            array_map('trim', explode(',', (string) $value)),
                            fn($v) => '' !== $v,
                        );
                    if (empty($ids)) {
                        return;
                    }
                    $query->whereIn('color_id', $ids);
                }),
                // body type (slug) - use only the post variant's subCategory
                AllowedFilter::callback('body_type', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $slugs = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($slugs)) {
                        return;
                    }
                    $query->whereHas('variant.subCategory', function ($q2) use ($slugs): void {
                        $q2->whereIn('slug', array_map('strval', $slugs))->where('is_active', true);
                    });
                }),
                // seller type
                AllowedFilter::callback('seller_type', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('seller_type', array_map('strval', $values));
                }),
                // ad type (normal/featured)
                AllowedFilter::callback('ad_type', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $val = mb_strtolower((string) $value);
                    if ('featured' === $val) {
                        $query->whereNotNull('feature_expiry_date')->whereDate('feature_expiry_date', '>=', now()->toDateString());
                    } elseif ('normal' === $val) {
                        $query->where(function ($q): void {
                            $q->whereNull('feature_expiry_date')->orWhereDate('feature_expiry_date', '<', now()->toDateString());
                        });
                    } else {
                        $query->where('ad_type', $val);
                    }
                }),
                // ad types (multi-value: featured,normal or custom types)
                AllowedFilter::callback('ad_types', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_filter(array_map('strval', $value), fn($v) => '' !== trim($v))
                        : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $values = array_map(fn($v) => mb_strtolower((string) $v), $values);

                    $query->where(function ($q) use ($values): void {
                        $handled = false;
                        if (in_array('featured', $values, true)) {
                            $q->orWhere(function ($qq): void {
                                $qq->whereNotNull('feature_expiry_date')
                                    ->whereDate('feature_expiry_date', '>=', now()->toDateString());
                            });
                            $handled = true;
                        }
                        if (in_array('normal', $values, true)) {
                            $q->orWhere(function ($qq): void {
                                $qq->whereNull('feature_expiry_date')
                                    ->orWhereDate('feature_expiry_date', '<', now()->toDateString());
                            });
                            $handled = true;
                        }
                        $other = array_values(array_diff($values, ['featured', 'normal']));
                        if ( ! empty($other)) {
                            $q->orWhereIn('ad_type', array_map('strval', $other));
                        } elseif ( ! $handled) {
                            // no-op if nothing matched
                        }
                    });
                }),
                // enums
                AllowedFilter::callback('engine_type', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('engine_type', array_map('strval', $values));
                }),
                AllowedFilter::callback('transmission', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('transmission', array_map('strval', $values));
                }),
                AllowedFilter::callback('assembly', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('assembly', array_map('strval', $values));
                }),
                AllowedFilter::callback('fuel_type', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v);
                    if (empty($values)) {
                        return;
                    }
                    $query->whereIn('fuel_type', array_map('strval', $values));
                }),
                // subscription filter - show only posts with active subscriptions

            ])
            ->allowedSorts(['price', 'created_at', 'year', 'mileage'])
            ->defaultSort('-created_at', 'id');

        // Compose each page with up to `show_feature_ads` featured items, then fill with normal items
        $page = (int) ($request->query('page', 1));
        // If filtering exclusively to featured ads, bypass mixing and paginate normally
        $adType = $request->query('ad_type');
        if (null === $adType && array_key_exists('ad_type', $filters)) {
            $adType = $filters['ad_type'];
        }
        $adTypesParam = $request->query('ad_types');
        if (null === $adTypesParam && array_key_exists('ad_types', $filters)) {
            $adTypesParam = $filters['ad_types'];
        }
        $adTypes = [];
        if (is_string($adTypesParam)) {
            $adTypes = array_values(array_filter(array_map('trim', explode(',', $adTypesParam)), fn($v) => '' !== $v));
        } elseif (is_array($adTypesParam)) {
            $adTypes = array_values(array_filter(array_map(fn($v) => trim((string) $v), $adTypesParam), fn($v) => '' !== $v));
        }
        $adTypes = array_map(fn($v) => mb_strtolower((string) $v), $adTypes);
        $isFeaturedOnly = (is_string($adType) && 'featured' === mb_strtolower($adType))
            || ( ! empty($adTypes) && 1 === count(array_unique($adTypes)) && 'featured' === $adTypes[0]);

        if ($isFeaturedOnly) {
            $paginator = $base->paginate($perPage)->appends($request->query());
        } else {
            $showFeatured = (int) ($request->query('show_feature_ads', 5));
            if ($showFeatured < 0) {
                $showFeatured = 0;
            }
            if ($showFeatured > $perPage) {
                $showFeatured = $perPage;
            }

            $featuredBase = (clone $base)
                ->whereNotNull('feature_expiry_date')
                ->whereDate('feature_expiry_date', '>=', now()->toDateString());
            $normalBase = (clone $base)
                ->where(function ($q): void {
                    $q->whereNull('feature_expiry_date')
                        ->orWhereDate('feature_expiry_date', '<', now()->toDateString());
                });

            $featuredTotal = (clone $featuredBase)->count();
            $normalTotal = (clone $normalBase)->count();
            $total = $featuredTotal + $normalTotal; // same as (clone $base)->count()

            $featuredOffset = max(0, ($page - 1) * $showFeatured);
            $normalPerPage = $perPage - $showFeatured;
            $featuredShortfallBeforePage = max(0, ($page - 1) * $showFeatured - $featuredTotal);
            $normalOffset = max(0, ($page - 1) * max(0, $normalPerPage) + $featuredShortfallBeforePage);

            $featuredItems = collect();
            if ($showFeatured > 0) {
                $featuredItems = (clone $featuredBase)
                    ->skip($featuredOffset)
                    ->take($showFeatured)
                    ->get();
            }

            $normalQuota = max(0, $perPage - $featuredItems->count());
            $normalItems = collect();
            if ($normalQuota > 0) {
                $normalItems = (clone $normalBase)
                    ->skip($normalOffset)
                    ->take($normalQuota)
                    ->get();
            }

            $items = $featuredItems->concat($normalItems)->values();
            $paginator = new LengthAwarePaginator($items, $total, $perPage, $page);
            $paginator->appends($request->query());
        }

        $posts = $paginator->getCollection();

        $isAuthenticated = null !== $request->user();

        // Preload wishlist flags for current page for the authenticated user
        $wishlistedIds = [];
        if ($isAuthenticated) {
            $userId = (int) $request->user()->id;
            $postIds = $posts->pluck('id')->all();
            if ( ! empty($postIds)) {
                $wishlistedIds = \App\Models\WishList::query()
                    ->where('user_id', $userId)
                    ->whereIn('post_id', $postIds)
                    ->pluck('post_id')
                    ->map(fn($v) => (int) $v)
                    ->all();
            }
        }

        $data = $posts->map(function (Post $p) use ($isAuthenticated, $wishlistedIds) {
            $variant = $p->variant;
            $model = optional($variant)->vehicleModel;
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
                'assembly' => $p->assembly,
                'color_id' => $p->color_id,
                'area_id' => $p->area_id,
                'city_id' => $p->city_id ?? $p->area?->city?->id,
                'city' => $p->city?->name ?? $p->area?->city?->name,
                'province' => $p->area?->city?->province?->name,
                'registered_city_id' => $p->registered_city_id,
                'registered_city' => $p->registeredCity?->name,
                'registered_province_id' => $p->registered_province_id,
                'registered_province' => $p->registeredProvince?->name,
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
                'is_auction' => (bool) ($p->auction_id || $p->auction_url),
                'is_inspection' => (bool) ($p->inspection_id || $p->inspection_url),
            ];
            if ($p->engine_type && 'electric' === mb_strtolower($p->engine_type)) {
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
                $result['in_wishlist'] = in_array((int) $p->id, $wishlistedIds, true);
            }

            return $result;
        })->values();

        return response()->json([
            'dealer' => $dealer,
            'data' => $data,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
