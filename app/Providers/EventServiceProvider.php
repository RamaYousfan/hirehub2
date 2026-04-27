<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Events\ProjectCreated;
use App\Events\BidAccepted;
use App\Events\ReviewCreated;

use App\Listeners\SendProjectNotification;
use App\Listeners\HandleBidAccepted;
use App\Listeners\UpdateFreelancerRating;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ProjectCreated::class => [
            SendProjectNotification::class,
        ],

        BidAccepted::class => [
            HandleBidAccepted::class,
        ],

        ReviewCreated::class => [
            UpdateFreelancerRating::class,
        ],
    ];
}