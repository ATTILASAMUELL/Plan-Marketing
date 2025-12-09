<?php

namespace App\Application\DTOs;

use App\Domain\Enums\TaskDifficulty;
use App\Domain\Enums\TaskStatus;

class CreateTaskDTO
{
    public function __construct(
        public readonly string $title,
        public readonly TaskDifficulty $difficulty,
        public readonly int $projectId,
        public readonly bool $completed = false,
        public readonly ?TaskStatus $status = null
    ) {}

    public function toArray(): array
    {
        $data = [
            'title' => $this->title,
            'difficulty' => $this->difficulty->value,
            'project_id' => $this->projectId,
            'completed' => $this->completed,
        ];

        if ($this->status) {
            $data['status'] = $this->status->value;
        } else {
            $data['status'] = $this->completed ? TaskStatus::CONCLUIDA->value : TaskStatus::PENDENTE->value;
        }

        return $data;
    }
}

