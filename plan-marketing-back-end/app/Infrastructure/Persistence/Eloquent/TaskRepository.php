<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function findAll(): Collection
    {
        return Task::all();
    }

    public function findById(int $id): ?Task
    {
        return Task::find($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    public function findWithProject(int $id): ?Task
    {
        return Task::with('project')->find($id);
    }

    public function findAllWithProject(): Collection
    {
        return Task::with('project')->latest()->get();
    }

    public function toggleCompletion(Task $task): Task
    {
        $completed = !$task->completed;
        $status = $completed ? \App\Domain\Enums\TaskStatus::CONCLUIDA : \App\Domain\Enums\TaskStatus::PENDENTE;
        
        $task->update([
            'completed' => $completed,
            'status' => $status->value
        ]);
        return $task->fresh();
    }

    public function updateStatus(Task $task, string $status): Task
    {
        $task->update(['status' => $status]);
        return $task->fresh();
    }
}

