<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyProgressReport extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'percent'     => 'integer',
        'reported_at' => 'datetime',
    ];

    public function survey()
    {
        return $this->belongsTo(SurveyRequest::class, 'survey_request_id');
    }

    public function photos()
    {
        return $this->hasMany(SurveyProgressPhoto::class, 'survey_progress_report_id');
    }
}
