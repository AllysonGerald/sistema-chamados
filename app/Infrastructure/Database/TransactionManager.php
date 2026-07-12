<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Shared\Exceptions\InfrastructureException;

/**
 * Encapsula controle transacional sobre a conexão PDO.
 */
final class TransactionManager
{
    public function __construct(private readonly \PDO $connection)
    {
    }

    /**
     * Executa o callback dentro de uma transação, com rollback automático
     * em caso de exceção.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function run(callable $callback): mixed
    {
        $this->connection->beginTransaction();

        try {
            $result = $callback();
            $this->connection->commit();

            return $result;
        } catch (\Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            if ($exception instanceof \PDOException) {
                throw new InfrastructureException(
                    'Não foi possível concluir a operação. Tente novamente.',
                    $exception,
                );
            }

            throw $exception;
        }
    }
}
