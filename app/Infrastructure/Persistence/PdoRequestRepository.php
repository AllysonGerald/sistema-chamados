<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Request\Entities\Request;
use App\Domain\Request\Enums\RequestStatus;
use App\Domain\Request\Repositories\RequestRepositoryInterface;
use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Infrastructure\Logging\FileLogger;

/**
 * Implementação PDO do repositório de solicitações.
 *
 * Toda consulta que envolve um registro específico é sempre filtrada
 * também por user_id, impedindo que um usuário manipule registros alheios.
 */
final class PdoRequestRepository implements RequestRepositoryInterface
{
    public function __construct(
        private readonly \PDO $connection,
        private readonly ?FileLogger $logger = null,
    ) {
    }

    public function save(Request $request): int
    {
        $sql = <<<'SQL'
            INSERT INTO requests (title, description, status, user_id)
            VALUES (:title, :description, :status, :user_id)
            RETURNING id
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute([
                'title' => $request->title(),
                'description' => $request->description(),
                'status' => $request->status()->value,
                'user_id' => $request->userId(),
            ]);

            return (int) $statement->fetchColumn();
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao salvar solicitação.', ['user_id' => $request->userId()]);

            throw new InfrastructureException(
                'Não foi possível cadastrar a solicitação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function listByUserId(int $userId): array
    {
        $sql = <<<'SQL'
            SELECT id, title, description, status, user_id, created_at, completed_at
            FROM requests
            WHERE user_id = :user_id
            ORDER BY (status = 'OPEN') DESC, created_at DESC
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute(['user_id' => $userId]);

            return array_map(
                fn (array $row): Request => $this->hydrate($row),
                $statement->fetchAll(),
            );
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao listar solicitações.', ['user_id' => $userId]);

            throw new InfrastructureException(
                'Não foi possível carregar as solicitações. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function findByIdAndUserId(int $requestId, int $userId): ?Request
    {
        $sql = <<<'SQL'
            SELECT id, title, description, status, user_id, created_at, completed_at
            FROM requests
            WHERE id = :id
              AND user_id = :user_id
            LIMIT 1
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute(['id' => $requestId, 'user_id' => $userId]);

            $row = $statement->fetch();

            if ($row === false) {
                return null;
            }

            return $this->hydrate($row);
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao buscar solicitação.', ['request_id' => $requestId]);

            throw new InfrastructureException(
                'Não foi possível concluir a operação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function update(Request $request): void
    {
        $sql = <<<'SQL'
            UPDATE requests
            SET status = :status,
                completed_at = :completed_at
            WHERE id = :id
              AND user_id = :user_id
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute([
                'status' => $request->status()->value,
                'completed_at' => $request->completedAt()?->format('Y-m-d H:i:sP'),
                'id' => $request->id(),
                'user_id' => $request->userId(),
            ]);
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao atualizar solicitação.', ['request_id' => $request->id()]);

            throw new InfrastructureException(
                'Não foi possível concluir a operação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function delete(int $requestId, int $userId): bool
    {
        $sql = 'DELETE FROM requests WHERE id = :id AND user_id = :user_id';

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute(['id' => $requestId, 'user_id' => $userId]);

            return $statement->rowCount() > 0;
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao excluir solicitação.', ['request_id' => $requestId]);

            throw new InfrastructureException(
                'Não foi possível concluir a operação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): Request
    {
        return new Request(
            (int) $row['id'],
            (string) $row['title'],
            (string) $row['description'],
            (int) $row['user_id'],
            RequestStatus::from((string) $row['status']),
            new \DateTimeImmutable((string) $row['created_at']),
            $row['completed_at'] !== null ? new \DateTimeImmutable((string) $row['completed_at']) : null,
        );
    }
}
