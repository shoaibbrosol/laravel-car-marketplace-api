<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionSheet extends Model
{
    protected $fillable = ["auction_id", "chassis_number", "report_data", "lot_data", "lot_id"];

    protected $casts = [
        'lot_data' => 'array',
    ];

     public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }
}
