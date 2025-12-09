<?php

namespace Tests\Unit\Domain\Services;

use App\Domain\Entities\Project;
use App\Domain\Entities\Task;
use App\Domain\Repositories\ProjectRepositoryInterface;
use App\Domain\Services\ProjectService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Tests\TestCase;

class ProjectServiceTest extends TestCase
{
    public function test_calculate_progress_returns_zero_when_no_tasks(): void
    {
        $repository = Mockery::mock(ProjectRepositoryInterface::class);
        $service = new ProjectService($repository);

        $project = new Project();
        $project->setRelation('tasks', new Collection());

        $progress = $service->calculateProgress($project);

        $this->assertEquals(0.0, $progress);
    }

    public function test_calculate_progress_with_completed_tasks(): void
    {
        $repository = Mockery::mock(ProjectRepositoryInterface::class);
        $service = new ProjectService($repository);

        $project = new Project();
        
        $tasks = new Collection([
            $this->createTask('baixa', true),    // 1 ponto, concluída
            $this->createTask('média', true),    // 4 pontos, concluída
            $this->createTask('alta', false),    // 12 pontos, não concluída
        ]);

        $project->setRelation('tasks', $tasks);

        $progress = $service->calculateProgress($project);

        // Total: 1 + 4 + 12 = 17 pontos
        // Concluído: 1 + 4 = 5 pontos
        // Progresso: (5 / 17) * 100 = 29.41%
        $this->assertEquals(29.41, $progress);
    }

    public function test_calculate_progress_all_completed(): void
    {
        $repository = Mockery::mock(ProjectRepositoryInterface::class);
        $service = new ProjectService($repository);

        $project = new Project();
        
        $tasks = new Collection([
            $this->createTask('baixa', true),
            $this->createTask('média', true),
            $this->createTask('alta', true),
        ]);

        $project->setRelation('tasks', $tasks);

        $progress = $service->calculateProgress($project);

        $this->assertEquals(100.0, $progress);
    }

    private function createTask(string $difficulty, bool $completed): Task
    {
        $task = new Task();
        $task->difficulty = $difficulty;
        $task->completed = $completed;
        return $task;
    }
}

