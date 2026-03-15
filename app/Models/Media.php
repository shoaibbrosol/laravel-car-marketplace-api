<?php

namespace App\Models;

use App\Services\FileService;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Media extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ulid',
        'name',
        'path',
        'type',
        'display_name',
        'description',
        'slug',
        'icon',
        'is_active',
        'is_default',
        'sort_order',
        'mediaable_type',
        'mediaable_id',
        'is_thumbnail'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        parent::booted();

        static::creating(function ($media) {
            if (empty($media->ulid)) {
                $media->ulid = (string) Str::ulid();
            }

            if ($media->name) {
                FileService::linkFile($media->name, $media->s3_check ? 's3' : 'public');
            }
        });


        static::deleting(function ($media) {
            if ($media->isForceDeleting() && $media->name && $media->type === 'image') {
                $delete = request()->boolean('force_detach', false);
                FileService::unlinkFile($media->name, $delete, $media->s3_check ? 's3' : 'public');
            }
        });

        static::deleted(function ($media) {
            if ($media->isForceDeleting() && $media->name && $media->type === 'image') {
                FileService::unlinkFile($media->name, true, $media->s3_check ? 's3' : 'public');
            }
        });
    }

    /**
     * Polymorphic relation to the owning model.
     */
    public function mediaable()
    {
        return $this->morphTo();
    }

    public function getPathAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        $baseUrl = rtrim(env('AWS_S3_URL', env('APP_URL')), '/');

        // If already a full URL, return as-is
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return $baseUrl  . '/' . ltrim($value, '/');
    }
}
