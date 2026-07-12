<?php

declare(strict_types=1);

namespace App\Domain\Request\Enums;

enum RequestStatus: string
{
    case OPEN = 'OPEN';
    case COMPLETED = 'COMPLETED';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Aberto',
            self::COMPLETED => 'Concluído',
        };
    }

    /**
     * Classe CSS de badge Bootstrap correspondente ao status.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::OPEN => 'text-bg-warning',
            self::COMPLETED => 'text-bg-success',
        };
    }
}
