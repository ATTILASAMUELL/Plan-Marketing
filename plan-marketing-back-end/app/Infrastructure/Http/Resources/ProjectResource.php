<?php

namespace App\Infrastructure\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    private ?float $progress = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'tasks' => TaskResource::collection($this->whenLoaded('tasks')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];

        // Adiciona progresso se foi calculado
        if ($this->progress !== null) {
            $data['progress'] = $this->progress;
        }

        return $data;
    }

    /**
     * Define o progresso calculado do projeto.
     */
    public function withProgress(float $progress): self
    {
        $this->progress = $progress;
        return $this;
    }
}

