<?php

declare(strict_types=1);

namespace App\Application\Request\UseCases;

use App\Domain\Request\Entities\Request;
use App\Domain\Request\Repositories\RequestRepositoryInterface;

/**
 * Caso de uso: listar solicitações do usuário autenticado, da mais
 * recente para a mais antiga.
 */
final class ListRequestsUseCase
{
    public function __construct(
        private readonly RequestRepositoryInterface $requestRepository,
    ) {
    }

    /**
     * @return Request[]
     */
    public function execute(int $userId): array
    {
        return $this->requestRepository->listByUserId($userId);
    }
}
