<?php

namespace App\Domain\Enums;

enum TaskDifficulty: string
{
    case BAIXA = 'baixa';
    case MEDIA = 'média';
    case ALTA = 'alta';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::BAIXA => 'Baixa',
            self::MEDIA => 'Média',
            self::ALTA => 'Alta',
        };
    }
}

