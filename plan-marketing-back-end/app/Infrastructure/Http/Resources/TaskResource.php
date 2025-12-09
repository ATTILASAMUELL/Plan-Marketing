<?php

namespace App\Infrastructure\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'completed' => $this->completed,
            'difficulty' => $this->difficulty instanceof \App\Domain\Enums\TaskDifficulty 
                ? $this->difficulty->value 
                : $this->difficulty,
            'status' => $this->status instanceof \App\Domain\Enums\TaskStatus 
                ? $this->status->value 
                : ($this->status ?? ($this->completed ? 'concluida' : 'pendente')),
            'project_id' => $this->project_id,
            'project' => $this->whenLoaded('project', function () {
                return new ProjectResource($this->project);
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}

