<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionLead extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'phone',
        'email',
        'inspector_id',
        'post_id',
        'post_url',
        'make',
        'model',
        'variant',
        'model_year',
        'city',
        'area',
        'engine_capacity',
        'fuel_type',
        'mileage',
        'no_of_doors',
        'no_of_seats',
        'transmission',
        'chassis_number',
        'status',
        'reason',
        'date_time',
        'comments',
        'payment_method',
        'payment_status'
    ];
    public function reports()
    {
        return $this->hasMany(InspectionReport::class, 'inspection_lead_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function Inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
