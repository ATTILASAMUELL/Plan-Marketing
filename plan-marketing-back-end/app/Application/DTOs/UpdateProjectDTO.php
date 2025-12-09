<?php

namespace App\Application\DTOs;

class UpdateProjectDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}

