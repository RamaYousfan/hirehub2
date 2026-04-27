<?php

namespace App\Listeners;

use App\Events\BidAccepted;
use App\Jobs\SendBidAcceptedNotificationJob;

class HandleBidAccepted
{
    public function handle(BidAccepted $event): void
    {
        SendBidAcceptedNotificationJob::dispatch($event->bid);
    }
}