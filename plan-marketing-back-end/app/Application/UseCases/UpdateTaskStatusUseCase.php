<?php

namespace App\Application\UseCases;

use App\Domain\Entities\Task;
use App\Domain\Services\TaskService;
use App\Infrastructure\Cache\CacheService;

class UpdateTaskStatusUseCase
{
    public function __construct(
        private TaskService $taskService,
        private CacheService $cacheService
    ) {}

    public function execute(int $id, string $status): Task
    {
        $task = $this->taskService->updateTaskStatus($id, $status);
        
        $this->cacheService->invalidateTask($task->id, $task->project_id);

        return $task;
    }
}

