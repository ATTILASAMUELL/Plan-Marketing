<?php

namespace App\Application\UseCases;

use App\Application\DTOs\CreateProjectDTO;
use App\Domain\Entities\Project;
use App\Domain\Services\ProjectService;
use App\Infrastructure\Cache\CacheService;

class CreateProjectUseCase
{
    public function __construct(
        private ProjectService $projectService,
        private CacheService $cacheService
    ) {}

    public function execute(CreateProjectDTO $dto): Project
    {
        $project = $this->projectService->createProject($dto->toArray());
        
        $this->cacheService->invalidateProjectsList();
        $this->cacheService->setProject($project->id, $project);

        return $project;
    }
}

