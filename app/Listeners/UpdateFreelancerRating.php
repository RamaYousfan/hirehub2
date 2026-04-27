<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Jobs\RecalculateFreelancerRatingJob;

class UpdateFreelancerRating
{
    public function handle(ReviewCreated $event): void
    {
        RecalculateFreelancerRatingJob::dispatch(
            $event->review->freelancer_id
        );
    }
}