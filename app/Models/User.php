<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'university_id', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Same defaults as the database columns, so new models behave correctly before saving/reloading.
    protected $attributes = ['role' => 'university', 'is_active' => true];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Admins can manage every university; representatives only their own. */
    public function canManage(University $university): bool
    {
        return $this->isAdmin() || $this->university_id === $university->id;
    }
}
