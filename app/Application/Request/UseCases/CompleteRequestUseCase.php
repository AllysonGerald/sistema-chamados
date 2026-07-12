<?php

declare(strict_types=1);

namespace App\Application\Request\UseCases;

use App\Domain\Request\Repositories\RequestRepositoryInterface;
use App\Domain\Shared\Exceptions\NotFoundException;
use App\Domain\Shared\Exceptions\ValidationException;

/**
 * Caso de uso: concluir uma solicitação.
 *
 * A busca já é filtrada por usuário, o que impede tanto a conclusão de
 * registros de outro usuário quanto vaza a existência deles (retorna
 * NotFoundException em ambos os casos).
 */
final class CompleteRequestUseCase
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

        $request = $this->requestRepository->findByIdAndUserId($requestId, $userId);

        if ($request === null) {
            throw new NotFoundException('Solicitação não encontrada.');
        }

        $request->complete();

        $this->requestRepository->update($request);
    }
}
