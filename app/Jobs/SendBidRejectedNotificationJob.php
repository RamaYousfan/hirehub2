<?php

namespace App\Jobs;

use App\Models\Bid;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBidRejectedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Bid $bid) {}

    public function handle(NotificationService $notificationService): void
    {
        $notificationService->send(
            $this->bid->freelancer,
            'Your bid was rejected',
            ['project_id' => $this->bid->project_id]
        );
    }
}