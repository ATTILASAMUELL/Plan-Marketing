<?php

namespace App\Application\UseCases;

use App\Application\DTOs\CreateTaskDTO;
use App\Domain\Entities\Task;
use App\Domain\Services\TaskService;
use App\Infrastructure\Cache\CacheService;

class CreateTaskUseCase
{
    public function __construct(
        private TaskService $taskService,
        private CacheService $cacheService
    ) {}

    public function execute(CreateTaskDTO $dto): Task
    {
        $task = $this->taskService->createTask($dto->toArray());
        
        $this->cacheService->invalidateTask($task->id, $task->project_id);

        return $task;
    }
}

