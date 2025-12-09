<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?Task;

    public function create(array $data): Task;

    public function update(Task $task, array $data): Task;

    public function delete(Task $task): bool;

    public function findWithProject(int $id): ?Task;

    public function findAllWithProject(): Collection;

    public function toggleCompletion(Task $task): Task;

    public function updateStatus(Task $task, string $status): Task;
}

