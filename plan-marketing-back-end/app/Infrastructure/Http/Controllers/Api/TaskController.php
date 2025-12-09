<?php

namespace App\Infrastructure\Http\Controllers\Api;

use App\Application\DTOs\CreateTaskDTO;
use App\Application\UseCases\CreateTaskUseCase;
use App\Application\UseCases\DeleteTaskUseCase;
use App\Application\UseCases\ListTasksUseCase;
use App\Application\UseCases\ToggleTaskCompletionUseCase;
use App\Application\UseCases\UpdateTaskStatusUseCase;
use App\Domain\Services\TaskService;
use App\Infrastructure\Http\Controllers\Controller;
use App\Infrastructure\Http\Requests\StoreTaskRequest;
use App\Infrastructure\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(
        private ListTasksUseCase $listTasksUseCase,
        private CreateTaskUseCase $createTaskUseCase,
        private ToggleTaskCompletionUseCase $toggleTaskCompletionUseCase,
        private DeleteTaskUseCase $deleteTaskUseCase,
        private UpdateTaskStatusUseCase $updateTaskStatusUseCase,
        private TaskService $taskService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $tasks = $this->listTasksUseCase->execute();

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request): TaskResource
    {
        $validated = $request->validated();
        $dto = new CreateTaskDTO(
            title: $validated['title'],
            difficulty: \App\Domain\Enums\TaskDifficulty::from($validated['difficulty']),
            projectId: $validated['project_id'],
            completed: $validated['completed'] ?? false,
            status: isset($validated['status']) ? \App\Domain\Enums\TaskStatus::from($validated['status']) : null
        );

        $task = $this->createTaskUseCase->execute($dto);

        return new TaskResource($task);
    }

    public function toggle(int $id): TaskResource
    {
        $task = $this->toggleTaskCompletionUseCase->execute($id);

        return new TaskResource($task);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->deleteTaskUseCase->execute($id);

        return response()->json([
            'message' => 'Tarefa excluída com sucesso.'
        ], 200);
    }

    public function updateStatus(Request $request, int $id): TaskResource|JsonResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', \App\Domain\Enums\TaskStatus::values())]
        ]);

        try {
            $status = \App\Domain\Enums\TaskStatus::from($request->input('status'));
            $task = $this->updateTaskStatusUseCase->execute($id, $status->value);
            return new TaskResource($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 404);
        }
    }
}

