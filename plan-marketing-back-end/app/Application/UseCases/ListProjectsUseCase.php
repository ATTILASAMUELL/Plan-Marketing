<?php

namespace App\Application\UseCases;

use App\Domain\Services\ProjectService;
use App\Infrastructure\Cache\CacheService;
use Illuminate\Database\Eloquent\Collection;

class ListProjectsUseCase
{
    public function __construct(
        private ProjectService $projectService,
        private CacheService $cacheService
    ) {}

    public function execute(): Collection
    {
        $cached = $this->cacheService->getProjectsList();
        
        if ($cached !== null) {
            return $cached;
        }

        $projects = $this->projectService->getAllProjects();
        $this->cacheService->setProjectsList($projects);

        return $projects;
    }
}

