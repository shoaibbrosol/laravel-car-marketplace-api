<?php

namespace App\Http\Resources\Client\v1\Users;

use App\Http\Resources\Client\v1\Location\CityResource;
use App\Http\Resources\Client\v1\Location\CountryResource;
use App\Http\Resources\Client\v1\Location\ProvinceResource;
use App\Http\Resources\Client\v1\Roles\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Build default attributes
        $attributes = [
            'id' => (string) $this->id,
            'name' => $this->name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'is_active' => (bool) $this->is_active,
            'sort_order' => $this->sort_order,
            'bio' => $this->bio,
            'street_address' => $this->street_address,
            'zip_code' => $this->zip_code,
            'signup_type' => $this->signup_type,
            'country_id' => $this->country_id,
            'province_id' => $this->province_id,
            'city_id' => $this->city_id,
            'is_default' => (bool) $this->is_default,
            'email_verified_at' => $this->email_verified_at?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
            'deleted_at' => $this->deleted_at?->toDateTimeString(),
            'remember_me' => $this->remember_token ? true : false,
        ];

        // Handle media
        if ($this->relationLoaded('medias')) {
            $media = $this->resource->medias->sortBy('sort_order')->first();
            if (!empty($media)) {
                $attributes['image'] = $media->path; 
                $attributes['media'] = $media->path; 
                $attributes['media_id'] = $media->id; 
            }
        } else {
            $attributes['media'] = null;
        }

        return [
            'id' => (string) $this->id,
            'type' => 'users',
            'attributes' => $attributes,
            'relationships' => [
                'roles' => $this->whenLoaded('roles', fn() =>
                    $this->roles->isNotEmpty() ? RoleResource::collection($this->roles) : []
                ),
                'medias' => $this->whenLoaded('medias', fn() => $this->medias),
                'country' => $this->whenLoaded('country', fn() => $this->country ? new CountryResource($this->country) : null),
                'province' => $this->whenLoaded('province', fn() => $this->province ? new ProvinceResource($this->province) : null),
                'city' => $this->whenLoaded('city', fn() => $this->city ? new CityResource($this->city) : null),
            ],
            'links' => [
                'self' => route('client-v1:users:show'),
            ],
        ];
    }
}
