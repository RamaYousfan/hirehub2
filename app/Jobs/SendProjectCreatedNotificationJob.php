<?php

namespace App\Jobs;

use App\Models\Project;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendProjectCreatedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Project $project) {}

    public function handle(NotificationService $notificationService): void
    {
        $freelancers = $this->project->client->freelancers ?? [];

        foreach ($freelancers as $freelancer) {
            $notificationService->send(
                $freelancer,
                'New project posted',
                ['project_id' => $this->project->id]
            );
        }
    }
}