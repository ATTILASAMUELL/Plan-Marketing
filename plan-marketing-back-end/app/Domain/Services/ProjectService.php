<?php

namespace App\Domain\Services;

use App\Domain\Entities\Project;
use App\Domain\Repositories\ProjectRepositoryInterface;
use App\Domain\ValueObjects\EffortPoints;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository
    ) {}

    public function getAllProjects(): Collection
    {
        return $this->projectRepository->findAllWithTasks();
    }

    public function getProjectById(int $id): ?Project
    {
        return $this->projectRepository->findWithTasks($id);
    }

    public function createProject(array $data): Project
    {
        $project = $this->projectRepository->create($data);
        return $this->projectRepository->findWithTasks($project->id);
    }

    public function updateProject(int $id, array $data): ?Project
    {
        $project = $this->projectRepository->findById($id);
        
        if (!$project) {
            return null;
        }

        $this->projectRepository->update($project, $data);
        return $this->projectRepository->findWithTasks($id);
    }

    /**
     * Calcula o progresso ponderado do projeto baseado no esforço das tarefas.
     * 
     * Sistema de pontos:
     * - Baixa: 1 ponto
     * - Média: 4 pontos
     * - Alta: 12 pontos
     * 
     * O progresso é calculado como: (esforço das tarefas concluídas / esforço total) * 100
     * 
     * @param Project $project
     * @return float Progresso em porcentagem (0-100)
     */
    public function calculateProgress(Project $project): float
    {
        $tasks = $project->tasks;

        if ($tasks->isEmpty()) {
            return 0.0;
        }

        $totalEffort = 0;
        $completedEffort = 0;

        foreach ($tasks as $task) {
            $effort = EffortPoints::getPoints($task->difficulty);
            $totalEffort += $effort;

            if ($task->completed) {
                $completedEffort += $effort;
            }
        }

        if ($totalEffort === 0) {
            return 0.0;
        }

        return round(($completedEffort / $totalEffort) * 100, 2);
    }
}

