<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Cep;
use App\Domain\User\ValueObjects\Login;
use App\Infrastructure\Logging\FileLogger;

/**
 * Implementação PDO do repositório de usuários.
 *
 * Regras: apenas prepared statements, nenhuma regra de negócio aqui —
 * somente leitura/escrita e hidratação de entidades.
 */
final class PdoUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly \PDO $connection,
        private readonly ?FileLogger $logger = null,
    ) {
    }

    public function save(User $user): int
    {
        $sql = <<<'SQL'
            INSERT INTO users (name, cep, login, password_hash)
            VALUES (:name, :cep, :login, :password_hash)
            RETURNING id
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute([
                'name' => $user->name(),
                'cep' => $user->cep()->value(),
                'login' => $user->login()->value(),
                'password_hash' => $user->passwordHash(),
            ]);

            $id = $statement->fetchColumn();

            return (int) $id;
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao salvar usuário.', ['login' => $user->login()->value()]);

            throw new InfrastructureException(
                'Não foi possível concluir o cadastro. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function findByLogin(Login $login): ?User
    {
        $sql = <<<'SQL'
            SELECT id, name, cep, login, password_hash, created_at
            FROM users
            WHERE login = :login
            LIMIT 1
            SQL;

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute(['login' => $login->value()]);

            $row = $statement->fetch();

            if ($row === false) {
                return null;
            }

            return $this->hydrate($row);
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao buscar usuário por login.');

            throw new InfrastructureException(
                'Não foi possível concluir a operação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    public function existsByLogin(Login $login): bool
    {
        $sql = 'SELECT 1 FROM users WHERE login = :login LIMIT 1';

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute(['login' => $login->value()]);

            return $statement->fetchColumn() !== false;
        } catch (\PDOException $exception) {
            $this->logger?->error('Falha ao verificar duplicidade de login.');

            throw new InfrastructureException(
                'Não foi possível concluir a operação. Tente novamente mais tarde.',
                $exception,
            );
        }
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            Cep::fromInput((string) $row['cep']),
            Login::fromInput((string) $row['login']),
            (string) $row['password_hash'],
            new \DateTimeImmutable((string) $row['created_at']),
        );
    }
}
