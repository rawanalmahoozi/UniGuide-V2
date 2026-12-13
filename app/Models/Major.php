<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasTranslations;

    protected $fillable = [
        'college_id', 'name', 'name_ar', 'description', 'description_ar', 'duration',
        'Study_Plan', 'Teaching_Methods', 'Assessment_Methods', 'Skills',
        'Career_Opportunities', 'video_link',
    ];

    protected $casts = [
        'Study_Plan' => 'array',
        'Teaching_Methods' => 'array',
        'Assessment_Methods' => 'array',
        'Skills' => 'array',
        'Career_Opportunities' => 'array',
    ];

    public const EDITABLE = [
        'name', 'name_ar', 'description', 'description_ar', 'duration',
        'Study_Plan', 'Teaching_Methods', 'Assessment_Methods', 'Skills', 'Career_Opportunities', 'video_link',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    /** True when the major has no details yet (shows a "coming soon" panel). */
    public function isEmpty(): bool
    {
        return empty($this->description) && empty($this->duration) && empty($this->Study_Plan)
            && empty($this->Skills) && empty($this->Career_Opportunities) && empty($this->video_link);
    }

    /** Study plan sorted Year 1, Year 2, ... */
    public function sortedStudyPlan(): array
    {
        $plan = $this->Study_Plan ?? [];
        uksort($plan, 'strnatcasecmp');

        return $plan;
    }
}
