<?php

namespace App\Listeners;

use App\Events\ProjectCreated;
use App\Jobs\SendProjectCreatedNotificationJob;

class SendProjectNotification
{
    public function handle(ProjectCreated $event): void
    {
        SendProjectCreatedNotificationJob::dispatch($event->project);
    }
}