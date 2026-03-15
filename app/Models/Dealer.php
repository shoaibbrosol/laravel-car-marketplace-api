<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dealer extends Model
{
    protected $table = 'dealers';

    protected $fillable = ['sale_agent_id', 'dealer_id'];

    public function saleAgent() {
        return $this->belongsTo(User::class, 'sale_agent_id');
    }
    
    public function dealer() {
        return $this->belongsTo(User::class, 'dealer_id');
    }
}
