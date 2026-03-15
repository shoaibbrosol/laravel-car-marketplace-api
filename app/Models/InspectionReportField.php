<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionReportField extends Model
{
    protected $fillable = [
        'inspection_report_id',
        'inspection_field_id',
        'field_score',
        'field_percentage',
        'field_color',
    ];
    public function report()
    {
        return $this->belongsTo(InspectionReport::class, 'inspection_report_id');
    }

    public function field()
    {
        return $this->belongsTo(InspectionField::class, 'inspection_field_id');
    }

    public function options()
    {
        return $this->hasMany(InspectionReportFieldOption::class, 'inspection_report_field_id');
    }
    public function selectedOptions()
    {
        return $this->hasMany(InspectionReportFieldOption::class, 'inspection_report_field_id');
    }
    public function media()
    {
        return $this->morphMany(InspectionMedia::class, 'mediable')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
