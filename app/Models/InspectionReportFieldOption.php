<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionReportFieldOption extends Model
{
    protected $fillable = [
        'inspection_report_field_id',
        'inspection_field_option_id',
        'value',
        'score',
        'coordinates'
    ];
    public function reportField()
    {
        return $this->belongsTo(InspectionReportField::class, 'inspection_report_field_id');
    }

    public function option()
    {
        return $this->belongsTo(InspectionFieldOption::class, 'inspection_field_option_id');
    }
    public function media()
    {
        return $this->morphMany(InspectionMedia::class, 'mediable')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
