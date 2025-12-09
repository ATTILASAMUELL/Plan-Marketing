<?php

namespace App\Infrastructure\Providers;

use App\Domain\Repositories\ProjectRepositoryInterface;
use App\Domain\Repositories\TaskRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\ProjectRepository;
use App\Infrastructure\Persistence\Eloquent\TaskRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class
        );

        $this->app->bind(
            TaskRepositoryInterface::class,
            TaskRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}

