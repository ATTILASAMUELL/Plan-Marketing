<?php

namespace App\Domain\Enums;

enum TaskStatus: string
{
    case PENDENTE = 'pendente';
    case EM_PROGRESSO = 'em_progresso';
    case CONCLUIDA = 'concluida';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::EM_PROGRESSO => 'Em Progresso',
            self::CONCLUIDA => 'Concluída',
        };
    }
}

