<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityApplication extends Model
{
    protected $fillable = [
        'university_id', 'university_name', 'type', 'website',
        'contact_name', 'job_title', 'email', 'phone', 'password', 'message',
        'status', 'reviewer_id', 'review_note', 'reviewed_at',
    ];

    protected $hidden = ['password'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /** Name to show in lists, whether the university is new or existing. */
    public function universityLabel(): string
    {
        return $this->university?->t('name') ?? $this->university_name;
    }

    public function isNewUniversity(): bool
    {
        return $this->university_id === null;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
