<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class AuctionSheetDetail extends Model
{
    protected $table = "auction_sheet_details";

    protected $fillable = ["auction_sheet_id", "name", "email", "auction_id", "phone_number", "uuid", "user_id", "source", "chassis_number", "email_count", "source", "is_quota", "status", "order_number", "lot_id", "seller_type"];

    protected $appends = ['url', 'media_url'];

    public function getUrlAttribute(): string
    {
        if ($this->chassis_number) {
            return env('FRONTEND_URL') . '/auction-sheet-pdf/' . $this->chassis_number . '/' . $this->auction_id;
            // return route('download-auction-report', ['chassis_no' => $this->chassis_number, 'auction_id' => $this->auction_id]);
        } else {
            return '';
        }
    }

    public function getMediaUrlAttribute(): ?string
    {
        return $this->auctionSheet?->medias->first()?->path;
    }

    public static function getLastId()
    {
        $lastRec = self::latest()->first();
        if ($lastRec) {
            return $lastRec->id + 1;
        }
        return 1;
    }

    public function auctionSheet()
    {
        return $this->belongsTo(AuctionSheet::class, 'auction_sheet_id')->with('medias');
    }

    public function order_item()
    {
        return $this->morphOne(OrderItem::class, 'objectable')->latestOfMany('id');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function behalf() {
        return $this->morphOne(UserBehalfModel::class, 'object');
    }

    protected static function booted(): void
    {
        parent::booted();

        static::creating(function ($detail): void {
            $source = 'PostmanRuntime/7.29.2' === request()->header('User-Agent') ? 'mobile' : 'web';
            $detail->source = $source;
            $detail->user_id = auth()->id();
            $detail->uuid = (string) Str::ulid();
        });
    }
}
