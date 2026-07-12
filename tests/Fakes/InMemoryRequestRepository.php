<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Domain\Request\Entities\Request;
use App\Domain\Request\Enums\RequestStatus;
use App\Domain\Request\Repositories\RequestRepositoryInterface;

/**
 * Repositório de solicitações em memória, usado para isolar os casos de
 * uso de uma dependência real de banco de dados nos testes unitários.
 */
final class InMemoryRequestRepository implements RequestRepositoryInterface
{
    /**
     * @var Request[]
     */
    private array $requests = [];

    private int $nextId = 1;

    public function save(Request $request): int
    {
        $id = $this->nextId++;
        $this->requests[$id] = $request->withId($id);

        return $id;
    }

    public function listByUserId(int $userId): array
    {
        $result = array_values(array_filter(
            $this->requests,
            static fn (Request $request): bool => $request->belongsTo($userId),
        ));

        usort($result, static function (Request $a, Request $b): int {
            $aIsOpen = $a->status() === RequestStatus::OPEN;
            $bIsOpen = $b->status() === RequestStatus::OPEN;

            if ($aIsOpen !== $bIsOpen) {
                return $aIsOpen ? -1 : 1;
            }

            return $b->createdAt() <=> $a->createdAt();
        });

        return $result;
    }

    public function findByIdAndUserId(int $requestId, int $userId): ?Request
    {
        $request = $this->requests[$requestId] ?? null;

        if ($request === null || !$request->belongsTo($userId)) {
            return null;
        }

        return $request;
    }

    public function update(Request $request): void
    {
        $id = $request->id();

        if ($id !== null) {
            $this->requests[$id] = $request;
        }
    }

    public function delete(int $requestId, int $userId): bool
    {
        $request = $this->findByIdAndUserId($requestId, $userId);

        if ($request === null) {
            return false;
        }

        unset($this->requests[$requestId]);

        return true;
    }
}
