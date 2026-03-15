<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\UserOnlineStatus;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Notifications\ResetPasswordNotification;
use App\Models\Post;
use App\Traits\HasSortOrder;
use Illuminate\Support\Facades\Hash;

/**
 * Class User
 *
 * Represents a user in the application.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 */
final class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles, HasPermissions, HasSortOrder;

    // Optional: Define guard if using custom guard with Spatie
    protected $guard_name = 'api';

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'remember_token',
        'email_verified_at',
        'phone_number',
        'bio',
        'street_address',
        'zip_code',
        'country_id',
        'province_id',
        'city_id',
        'is_default',
        'sort_order',
        'is_active',
        'status',
        'last_seen_at',
        'receive_marketing_emails',
        'is_mannual',
        'signup_type',
        'seller_type',
        'social_provider'
    ];
    
    protected $attributes = [
        'sort_order' => 0,
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'last_seen_at' => 'datetime',
    ];
    
    protected static function booted(): void
    {
        parent::booted();
        
        static::creating(function ($user) {
            if (empty($user->ulid)) {
                $user->ulid = (string) Str::ulid();
            }
        });
    }

    public function getFirstNameAttribute(?string $value): ?string
    {
        if (!empty($value)) {
            return $value;
        }

        $name = $this->attributes['name'] ?? '';
        $parts = explode(' ', trim($name));
        return $parts[0] ?? null;
    }

    public function getLastNameAttribute(?string $value): ?string
    {
        if (!empty($value)) {
            return $value;
        }

        $name = $this->attributes['name'] ?? '';
        $parts = explode(' ', trim($name));
        array_shift($parts); // remove first part
        return !empty($parts) ? implode(' ', $parts) : null;
    }

    protected function updateNameFromParts(): void
    {
        $first = $this->attributes['first_name'] ?? '';
        $last  = $this->attributes['last_name'] ?? '';
        $this->attributes['name'] = trim("{$first} {$last}");
    }

    /* Associations - Relationships */

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? Hash::make($value) : null
        );
    }

    
    /* Associations - Relationships */

    public function getAutoDeleteRelations(): array
    {
        return [
            'posts',
            // other related models
        ];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
        // Use Laravel's built-in notification if custom one does not exist
        //$this->notify(new \Illuminate\Auth\Notifications\ResetPassword($token));
    }

    public function otp() {
        return $this->morphMany(Otp::class, 'objectable');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function getIsOnlineAttribute(): bool
    {
        return $this->last_seen_at?->gt(now()->subMinutes(5)) ?? false;
    }

    /**
     * Update last seen timestamp
     */
    public function updateLastSeen()
    {
        $this->update([
            'last_seen_at' => now()
        ]);

        // Broadcast online status
        broadcast(new UserOnlineStatus($this->id, true));
    }

    /**
     * Get all conversations where user is a participant
     */
    public function getAllConversations()
    {
        return Conversation::where('participant_one_id', $this->id)
            ->orWhere('participant_two_id', $this->id)
            ->with(['participantOne', 'participantTwo'])
            ->get();
    }

    public function dealers() {
        return $this->hasMany(Dealer::class, 'sale_agent_id');
    }
    
    public function isDealer() {
        return Dealer::where('dealer_id', $this->id)->exists();
    }

    public function dealer()
    {
        return $this->hasOne(Dealer::class, 'dealer_id', 'id');
    }
}
