<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelancerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'hourly_rate',
        'availability',
        'avatar',
        'portfolio_links',
        'is_verified'
    ];

    protected $casts = [
        'portfolio_links' => 'array',
        'hourly_rate' => 'decimal:2',
        'is_verified' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeVerified($q)
    {
        return $q->where('is_verified', true);
    }

    public function scopeAvailable($q)
    {
        return $q->where('availability', 'available');
    }
}