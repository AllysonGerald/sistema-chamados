<?php

declare(strict_types=1);

namespace App\Application\Request\DTOs;

/**
 * DTO de entrada para cadastro de solicitação. Carrega dados brutos vindos
 * do formulário HTTP, ainda não validados.
 */
final class CreateRequestInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly int $userId,
    ) {
    }
}
