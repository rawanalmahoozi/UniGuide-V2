<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    protected $fillable = [
        'user_id', 'university_id', 'subject_type', 'subject_id', 'action',
        'payload', 'original', 'status', 'reviewer_id', 'review_note', 'reviewed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'original' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    /** The live record this request is about (null for "create"). */
    public function subject()
    {
        $class = 'App\\Models\\'.$this->subject_type;

        return $this->subject_id ? $class::find($this->subject_id) : null;
    }

    /** Short human label, e.g. "Major: Bachelor of Cybersecurity". */
    public function label(): string
    {
        $name = $this->payload['name'] ?? $this->original['name'] ?? $this->subject()?->name ?? '';

        return __($this->subject_type).($name ? ': '.$name : '');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
