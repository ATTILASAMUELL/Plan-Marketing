<?php

namespace App\Application\UseCases;

use App\Domain\Services\TaskService;
use App\Infrastructure\Cache\CacheService;

class DeleteTaskUseCase
{
    public function __construct(
        private TaskService $taskService,
        private CacheService $cacheService
    ) {}

    public function execute(int $taskId): bool
    {
        $task = $this->taskService->getTaskById($taskId);
        $projectId = $task ? $task->project_id : null;
        
        $result = $this->taskService->deleteTask($taskId);
        
        if ($projectId) {
            $this->cacheService->invalidateTask($taskId, $projectId);
        }

        return $result;
    }
}

