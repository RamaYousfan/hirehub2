<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecalculateFreelancerRatingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $freelancerId) {}

    public function handle(): void
    {
        $freelancer = User::findOrFail($this->freelancerId);

        $avgRating = $freelancer->reviews()->avg('rating') ?? 0;

        $freelancer->freelancerProfile()->update([
            'rating' => round($avgRating, 2)
        ]);
    }
}