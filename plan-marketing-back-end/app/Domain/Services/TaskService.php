<?php

namespace App\Domain\Services;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function getAllTasks(): Collection
    {
        return $this->taskRepository->findAllWithProject();
    }

    public function getTaskById(int $id): ?Task
    {
        return $this->taskRepository->findWithProject($id);
    }

    public function createTask(array $data): Task
    {
        $task = $this->taskRepository->create($data);
        return $this->taskRepository->findWithProject($task->id);
    }

    public function toggleTaskCompletion(int $id): Task
    {
        $task = $this->taskRepository->findById($id);
        
        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        return $this->taskRepository->toggleCompletion($task);
    }

    public function deleteTask(int $id): bool
    {
        $task = $this->taskRepository->findById($id);
        
        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        return $this->taskRepository->delete($task);
    }

    public function updateTaskStatus(int $id, string $status): Task
    {
        $task = $this->taskRepository->findById($id);
        
        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        $statusEnum = \App\Domain\Enums\TaskStatus::from($status);
        $completed = $statusEnum === \App\Domain\Enums\TaskStatus::CONCLUIDA;
        
        $this->taskRepository->update($task, [
            'status' => $statusEnum->value,
            'completed' => $completed
        ]);

        return $this->taskRepository->findWithProject($id);
    }
}

