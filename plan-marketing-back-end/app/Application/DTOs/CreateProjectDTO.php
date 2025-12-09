<?php

namespace App\Application\DTOs;

class CreateProjectDTO
{
    public function __construct(
        public readonly string $name
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}

