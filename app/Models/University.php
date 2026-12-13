<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class University extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name', 'name_ar', 'slug', 'type', 'website', 'image',
        'overview', 'overview_ar', 'requirements', 'requirements_ar',
        'University_fees', 'fees_ar', 'available_scholarships', 'scholarships_ar',
        'verified_at',
    ];

    protected $casts = ['verified_at' => 'datetime'];

    protected array $translationMap = [
        'University_fees' => 'fees_ar',
        'available_scholarships' => 'scholarships_ar',
    ];

    /** Fields a university representative is allowed to propose changes to. */
    public const EDITABLE = [
        'name_ar', 'website', 'overview', 'overview_ar', 'requirements', 'requirements_ar',
        'University_fees', 'fees_ar', 'available_scholarships', 'scholarships_ar',
    ];

    protected static function booted(): void
    {
        // Every university gets a URL-friendly slug, e.g. "university-of-bahrain".
        static::saving(function (University $uni) {
            if (empty($uni->slug)) {
                $uni->slug = Str::slug($uni->name);
            }
        });
    }

    // URLs use the slug instead of the id or the full name.
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function colleges()
    {
        return $this->hasMany(College::class);
    }

    public function majors()
    {
        return $this->hasManyThrough(Major::class, College::class);
    }

    public function changeRequests()
    {
        return $this->hasMany(ChangeRequest::class);
    }

    public function imageUrl(): string
    {
        return asset($this->image ?: 'images/default.jpg');
    }
}
