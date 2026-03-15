<?php

namespace App\Http\Resources\Admin\v1\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Admin\v1\Roles\RoleResource;
use App\Http\Resources\Admin\v1\Location\CityResource;
use App\Models\AuctionSheetDetail;
use App\Models\Post;
use App\Models\WishList;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $requestedFields = collect(explode(',', $request->query('fields', '')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->values();

        $includeAllFields = $requestedFields->contains('*');

        $address = $this->makeAddress(
            $this->resource->street_address,
            $this->resource->area,
            $this->resource->city,
            $this->resource->province,
            $this->resource->country
        );

        if ($includeAllFields) {
            $attributes = collect($this->resource->toArray());
        } else {
            $defaultFields = collect([
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'first_name' => $this->resource->first_name,
                'last_name' => $this->resource->last_name,
                'email' => $this->resource->email,
                'is_active' => $this->resource->is_active,
                'bio' => $this->resource->bio,
                'street_address' => $this->resource->street_address,
                'complete_address' => $address,
                'country_id' => $this->resource->country_id,
                'province_id' => $this->resource->province_id,
                'is_dealer_selected' => !empty($this->resource->dealer),
                'sale_agent_id' => !empty($this->resource->dealer) ? $this->resource->dealer->sale_agent_id : null,
                'city_id' => $this->resource->city_id,
                'area_id' => $this->resource->area_id,
                'slogan' => $this->resource->slogan,
                'sale_agent' => $this->resource->can('users.sale-agent'),
                'zip_code' => $this->resource->zip_code,
                'phone_number' => $this->resource->phone_number,
                'sort_order' => $this->resource->sort_order,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'user_type' => $this->resource->user_type,
                'email_verify' => $this->resource->signup_type == 'email' || $this->resource->signup_type == 'both',
                'phone_verify' => $this->resource->signup_type == 'phone_number' || $this->resource->signup_type == 'both',
                'remember_me' => $this->resource->remember_token ? true : null,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
                'signup_type' => $this->resource->signup_type,
                'media_id' => null,
                'city_area' => collect([
                    optional($this->whenLoaded('area'))->name,
                    optional($this->whenLoaded('city'))->name,
                ])->filter()->implode(', '),
                'image' => null,
                'media' => null,
                'dealer_ids' => $this->resource->dealers->pluck('dealer_id')->map(fn($id) => (string) $id)->toArray(),
            ]);

            $attributes = $requestedFields->isNotEmpty()
                ? $defaultFields->only($requestedFields)
                : $defaultFields;
        }

        // ⭐ Add image when medias is loaded
        if ($this->relationLoaded('medias')) {
            $media = $this->resource->medias->sortBy('sort_order')->first();
            if (!empty($media)) {
                $attributes['image'] = $media->path;
                $attributes['media'] = $media->path;
                $attributes['media_id'] = $media->id;
            }
        }

        if ($this->relationLoaded('dealers')) {
            $attributes['dealer_ids'] = $this->resource->dealers
                ->pluck('dealer_id')            // get dealer IDs
                ->map(fn($id) => (string) $id)  // cast each ID to string
                ->toArray();
        }

        $myAds = Post::where('user_id', $this->resource->id)->where('status', 'active')->count();
        $myAuctionSheets = AuctionSheetDetail::where('user_id', $this->resource->id)->count();
        $myWishLists = WishList::where('user_id', $this->resource->id)->count();
        $myInspections = 0;

        return [
            'id' => (string) $this->resource->id,
            'type' => 'users',
            'attributes' => $attributes,
            'relationships' => [
                'roles' => $this->whenLoaded(
                    'roles',
                    fn() =>
                    $this->roles->isNotEmpty()
                        ? RoleResource::collection($this->roles)
                        : []
                ),
                'medias' => $this->whenLoaded(
                    'medias',
                    fn() =>
                    $this->resource->medias
                ),
                'city' => $this->whenLoaded(
                    'city',
                    fn() => new CityResource($this->resource->city)
                ),
                'area' => $this->whenLoaded('area')
            ],
            'links' => [
                'self' => route('admin-v1:users:show', $this->resource),
            ],
            'count' => [
                'myAds' => $myAds,
                'myAuctionSheets' => $myAuctionSheets,
                'myWishLists' => $myWishLists,
                'myInspections' => $myInspections,
            ]
        ];
    }

    private function makeAddress($address, $area, $city, $province, $country)
    {
        $components = array_filter([$address, $area?->name, $city?->name, $province?->name, $country?->name]);
        return implode(', ', $components);
    }
}
