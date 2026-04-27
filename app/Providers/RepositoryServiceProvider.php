<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Repositories\Interfaces\BidRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;

use App\Repositories\Eloquent\ProjectRepository;
use App\Repositories\Eloquent\BidRepository;
use App\Repositories\Eloquent\UserRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(BidRepositoryInterface::class, BidRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    public function boot(): void {}
}