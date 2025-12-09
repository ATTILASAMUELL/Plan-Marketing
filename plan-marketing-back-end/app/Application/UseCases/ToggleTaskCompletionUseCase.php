<?php

namespace App\Application\UseCases;

use App\Domain\Entities\Task;
use App\Domain\Services\TaskService;
use App\Infrastructure\Cache\CacheService;

class ToggleTaskCompletionUseCase
{
    public function __construct(
        private TaskService $taskService,
        private CacheService $cacheService
    ) {}

    public function execute(int $taskId): Task
    {
        $task = $this->taskService->toggleTaskCompletion($taskId);
        
        $this->cacheService->invalidateTask($task->id, $task->project_id);

        return $task;
    }
}

