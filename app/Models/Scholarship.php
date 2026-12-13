<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'scholarships';

    // min_gpa is the minimum high-school average in percent (e.g. 90).
    protected $fillable = [
        'name', 'name_ar', 'provider', 'min_gpa', 'description', 'description_ar', 'website', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'min_gpa' => 'float'];
}
