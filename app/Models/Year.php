<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class Year extends Model
{
    use HasFactory;

    protected $table = 'years';

    protected $fillable = [
        'name',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model): void {
            $model->ulid = (string) Str::ulid();
        });
    }
}
