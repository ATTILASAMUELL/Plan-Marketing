<?php

namespace App\Application\UseCases;

use App\Domain\Entities\Project;
use App\Domain\Services\ProjectService;
use App\Infrastructure\Cache\CacheService;

class GetProjectByIdUseCase
{
    public function __construct(
        private ProjectService $projectService,
        private CacheService $cacheService
    ) {}

    public function execute(int $id): ?Project
    {
        $cached = $this->cacheService->getProject($id);
        
        if ($cached !== null) {
            return $cached;
        }

        $project = $this->projectService->getProjectById($id);
        
        if ($project) {
            $this->cacheService->setProject($id, $project);
        }

        return $project;
    }
}

