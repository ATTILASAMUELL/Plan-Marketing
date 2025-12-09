<?php

namespace App\Application\UseCases;

use App\Application\DTOs\UpdateProjectDTO;
use App\Domain\Entities\Project;
use App\Domain\Services\ProjectService;
use App\Infrastructure\Cache\CacheService;

class UpdateProjectUseCase
{
    public function __construct(
        private ProjectService $projectService,
        private CacheService $cacheService
    ) {}

    public function execute(UpdateProjectDTO $dto): ?Project
    {
        $project = $this->projectService->updateProject($dto->id, $dto->toArray());
        
        if ($project) {
            $this->cacheService->invalidateProject($dto->id);
            $this->cacheService->setProject($project->id, $project);
        }

        return $project;
    }
}

