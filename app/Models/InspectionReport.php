<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionReport extends Model
{
    protected $fillable = [
        'inspection_lead_id',
        'inspection_section_id',
        'inspector_sub_group_id',
        'section_score',
        'section_percentage',
        'section_color',
    ];
    public function lead()
    {
        return $this->belongsTo(InspectionLead::class, 'inspection_lead_id');
    }

    public function section()
    {
        return $this->belongsTo(InspectionSection::class, 'inspection_section_id');
    }
    public function inspectorSubGroup()
    {
        return $this->belongsTo(InspectorSubGroup::class, 'inspector_sub_group_id');
    }
    public function reportFields()
    {
        return $this->hasMany(InspectionReportField::class, 'inspection_report_id');
    }
}
