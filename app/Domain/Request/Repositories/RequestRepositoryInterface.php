<?php

declare(strict_types=1);

namespace App\Domain\Request\Repositories;

use App\Domain\Request\Entities\Request;

interface RequestRepositoryInterface
{
    /**
     * Persiste uma nova solicitação e retorna o ID gerado.
     */
    public function save(Request $request): int;

    /**
     * @return Request[] Solicitações do usuário, ordenadas da mais
     *                    recente para a mais antiga.
     */
    public function listByUserId(int $userId): array;

    public function findByIdAndUserId(int $requestId, int $userId): ?Request;

    public function update(Request $request): void;

    /**
     * Exclui a solicitação somente se pertencer ao usuário informado.
     *
     * @return bool true se um registro foi de fato excluído.
     */
    public function delete(int $requestId, int $userId): bool;
}
