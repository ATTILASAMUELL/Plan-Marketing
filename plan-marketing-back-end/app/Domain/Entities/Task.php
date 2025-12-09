<?php

namespace App\Domain\Entities;

use App\Domain\Enums\TaskDifficulty;
use App\Domain\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'title',
        'completed',
        'difficulty',
        'status',
        'project_id',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'difficulty' => TaskDifficulty::class,
        'status' => TaskStatus::class,
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}

