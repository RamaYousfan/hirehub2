<?php

namespace App\Jobs;

use App\Models\Bid;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBidAcceptedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Bid $bid) {}

    public function handle(NotificationService $notificationService): void
    {
        $notificationService->send(
            $this->bid->freelancer,
            'Your bid was accepted',
            ['project_id' => $this->bid->project_id]
        );
    }
}