<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'reference_id',
        'name',
        'year',
        'mileage',
        'price',
        'description',
        'engine_type',
        'engine_capacity',
        'battery_capacity',
        'transmission',
        'assembly',
        'whatsapp_no',
        'phone_number',
        'email',
        'show_my_number',
        'seat_capacity',
        'fuel_type',
        'no_of_doors',
        'post_expiry_date',
        'feature_expiry_date',
        'display_name',
        'slug',
        'icon',
        'is_active',
        'is_default',
        'status',
        'ad_type',
        'seller_type',
        'sort_order',
        'feature_media_id',
        'variant_id',
        'model_id',
        'color_id',
        'area_id',
        'city_id',
        'registered_city_id',
        'registered_province_id',
        'user_id',
        'inspection_id',
        'inspection_url',
        'auction_id',
        'auction_url',
        'last_status_changed_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'show_my_number' => 'boolean',
        'post_expiry_date' => 'date',
        'feature_expiry_date' => 'date',
        'last_status_changed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationships
     */

    public function featureMedia()
    {
        return $this->belongsTo(Media::class, 'feature_media_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class, 'variant_id');
    }

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'model_id');
    }

    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function engagement()
    {
        return $this->hasOne(PostEngagement::class, 'post_id');
    }

    public function registeredCity()
    {
        return $this->belongsTo(City::class, 'registered_city_id');
    }

    public function registeredProvince()
    {
        return $this->belongsTo(Province::class, 'registered_province_id');
    }

    public function attributeValues()
    {
        return $this->hasMany(PostAttributeValue::class);
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediaable')->orderBy('sort_order');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable')->orderBy('sort_order');
    }

    public function behalf()
    {
        return $this->morphOne(UserBehalfModel::class, 'object');
    }

    public function descriptionTips(): BelongsToMany
    {
        return $this->belongsToMany(DescriptionTip::class, 'description_tip_post');
    }


    public function subscriptionEntitlement()
    {
        return $this->belongsTo(SubscriptionEntitlement::class);
    }

    // public function inspection()
    // {
    //     return $this->hasOne(InspectionLead::class, 'post_id')->latestOfMany('id');
    // }

    public function auctionSheet()
    {
        return $this->hasOne(AuctionSheet::class, 'auction_id', 'auction_id');
    }

    protected static function booted(): void
    {
        static::creating(function ($model): void {
            if (empty($model->reference_id)) {
                $model->reference_id = 'AD-' . Str::upper(Str::ulid());
            }

            $base = Str::slug($model->slug ?: ($model->name ?: $model->display_name ?: Str::ulid()));
            $slug = $base;
            $i = 1;
            while (static::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $base . '-' . (++$i);
            }
            $model->slug = $slug;
        });
    }


}
