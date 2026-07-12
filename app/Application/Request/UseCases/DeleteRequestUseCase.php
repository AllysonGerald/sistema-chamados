<?php

declare(strict_types=1);

namespace App\Application\Request\UseCases;

use App\Domain\Request\Repositories\RequestRepositoryInterface;
use App\Domain\Shared\Exceptions\NotFoundException;
use App\Domain\Shared\Exceptions\ValidationException;

/**
 * Caso de uso: excluir uma solicitação.
 *
 * A exclusão só ocorre quando o ID e o user_id correspondem ao mesmo
 * registro; caso contrário, lança NotFoundException.
 */
final class DeleteRequestUseCase
{
    public function __construct(
        private readonly RequestRepositoryInterface $requestRepository,
    ) {
    }

    public function execute(int $requestId, int $userId): void
    {
        if ($requestId <= 0) {
            throw ValidationException::forField('id', 'Identificador de solicitação inválido.');
        }

        $deleted = $this->requestRepository->delete($requestId, $userId);

        if (!$deleted) {
            throw new NotFoundException('Solicitação não encontrada.');
        }
    }
}
