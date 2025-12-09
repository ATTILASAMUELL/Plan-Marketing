<?php

namespace App\Application\UseCases;

use App\Domain\Services\TaskService;
use App\Infrastructure\Cache\CacheService;
use Illuminate\Database\Eloquent\Collection;

class ListTasksUseCase
{
    public function __construct(
        private TaskService $taskService,
        private CacheService $cacheService
    ) {}

    public function execute(): Collection
    {
        $cached = $this->cacheService->getTasksList();
        
        if ($cached !== null) {
            return $cached;
        }

        $tasks = $this->taskService->getAllTasks();
        $this->cacheService->setTasksList($tasks);

        return $tasks;
    }
}

