<?php

namespace App\Infrastructure\Http\Controllers\Api;

use App\Application\DTOs\CreateProjectDTO;
use App\Application\DTOs\UpdateProjectDTO;
use App\Application\UseCases\CreateProjectUseCase;
use App\Application\UseCases\GetProjectByIdUseCase;
use App\Application\UseCases\ListProjectsUseCase;
use App\Application\UseCases\UpdateProjectUseCase;
use App\Domain\Services\ProjectService;
use App\Infrastructure\Http\Controllers\Controller;
use App\Infrastructure\Http\Requests\StoreProjectRequest;
use App\Infrastructure\Http\Requests\UpdateProjectRequest;
use App\Infrastructure\Http\Resources\ProjectResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(
        private ListProjectsUseCase $listProjectsUseCase,
        private CreateProjectUseCase $createProjectUseCase,
        private GetProjectByIdUseCase $getProjectByIdUseCase,
        private UpdateProjectUseCase $updateProjectUseCase,
        private ProjectService $projectService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $projects = $this->listProjectsUseCase->execute();

        return ProjectResource::collection($projects);
    }

    public function show(string $id): ProjectResource|JsonResponse
    {
        $projectId = (int) $id;
        $project = $this->getProjectByIdUseCase->execute($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Projeto não encontrado.'
            ], 404);
        }

        $progress = $this->projectService->calculateProgress($project);

        return (new ProjectResource($project))->withProgress($progress);
    }

    public function store(StoreProjectRequest $request): ProjectResource
    {
        $dto = new CreateProjectDTO($request->validated()['name']);
        $project = $this->createProjectUseCase->execute($dto);

        return new ProjectResource($project);
    }

    public function update(UpdateProjectRequest $request, int $id): ProjectResource|JsonResponse
    {
        $dto = new UpdateProjectDTO($id, $request->validated()['name']);
        $project = $this->updateProjectUseCase->execute($dto);

        if (!$project) {
            return response()->json([
                'message' => 'Projeto não encontrado.'
            ], 404);
        }

        $progress = $this->projectService->calculateProgress($project);

        return (new ProjectResource($project))->withProgress($progress);
    }
}

