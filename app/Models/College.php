<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    use HasTranslations;

    protected $fillable = ['university_id', 'name', 'name_ar'];

    public const EDITABLE = ['name', 'name_ar'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function majors()
    {
        return $this->hasMany(Major::class);
    }
}
