<?php

namespace App\Infrastructure\Cache;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    private const CACHE_TTL = 3600; // 1 hora
    private const PROJECTS_LIST_KEY = 'projects:list';
    private const PROJECT_KEY_PREFIX = 'project:';
    private const TASKS_LIST_KEY = 'tasks:list';
    private const PROJECT_TASKS_KEY_PREFIX = 'project:tasks:';

    public function getProjectsList(): mixed
    {
        return Cache::get(self::PROJECTS_LIST_KEY);
    }

    public function setProjectsList($data): void
    {
        Cache::put(self::PROJECTS_LIST_KEY, $data, self::CACHE_TTL);
    }

    public function getProject(int $id): mixed
    {
        return Cache::get(self::PROJECT_KEY_PREFIX . $id);
    }

    public function setProject(int $id, $data): void
    {
        Cache::put(self::PROJECT_KEY_PREFIX . $id, $data, self::CACHE_TTL);
    }

    public function getTasksList(): mixed
    {
        return Cache::get(self::TASKS_LIST_KEY);
    }

    public function setTasksList($data): void
    {
        Cache::put(self::TASKS_LIST_KEY, $data, self::CACHE_TTL);
    }

    public function getProjectTasks(int $projectId): mixed
    {
        return Cache::get(self::PROJECT_TASKS_KEY_PREFIX . $projectId);
    }

    public function setProjectTasks(int $projectId, $data): void
    {
        Cache::put(self::PROJECT_TASKS_KEY_PREFIX . $projectId, $data, self::CACHE_TTL);
    }

    public function invalidateProjectsList(): void
    {
        Cache::forget(self::PROJECTS_LIST_KEY);
    }

    public function invalidateProject(int $id): void
    {
        Cache::forget(self::PROJECT_KEY_PREFIX . $id);
        Cache::forget(self::PROJECT_TASKS_KEY_PREFIX . $id);
        $this->invalidateProjectsList();
    }

    public function invalidateTasksList(): void
    {
        Cache::forget(self::TASKS_LIST_KEY);
    }

    public function invalidateTask(int $taskId, ?int $projectId = null): void
    {
        $this->invalidateTasksList();
        
        if ($projectId) {
            Cache::forget(self::PROJECT_TASKS_KEY_PREFIX . $projectId);
            Cache::forget(self::PROJECT_KEY_PREFIX . $projectId);
        }
    }

    public function invalidateAllProjects(): void
    {
        $this->invalidateProjectsList();
        $this->invalidateTasksList();
    }
}

