<?php

namespace App\Domain\ValueObjects;

use App\Domain\Enums\TaskDifficulty;

class EffortPoints
{
    public const BAIXA = 1;
    public const MEDIA = 4;
    public const ALTA = 12;

    private const POINTS_MAP = [
        TaskDifficulty::BAIXA->value => self::BAIXA,
        TaskDifficulty::MEDIA->value => self::MEDIA,
        TaskDifficulty::ALTA->value => self::ALTA,
    ];

    /**
     * Retorna os pontos de esforço para uma dificuldade.
     */
    public static function getPoints(TaskDifficulty $difficulty): int
    {
        return self::POINTS_MAP[$difficulty->value] ?? 0;
    }

    /**
     * Retorna todas as dificuldades válidas.
     */
    public static function getValidDifficulties(): array
    {
        return array_keys(self::POINTS_MAP);
    }
}

