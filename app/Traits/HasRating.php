<?php

namespace App\Traits;

trait HasRating
{
    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 2);
    }
}