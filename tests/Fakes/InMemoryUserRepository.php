<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Login;

/**
 * Repositório de usuários em memória, usado para isolar os casos de uso
 * de uma dependência real de banco de dados nos testes unitários.
 */
final class InMemoryUserRepository implements UserRepositoryInterface
{
    /**
     * @var User[]
     */
    private array $users = [];

    private int $nextId = 1;

    public function save(User $user): int
    {
        $id = $this->nextId++;
        $this->users[$id] = $user->withId($id);

        return $id;
    }

    public function findByLogin(Login $login): ?User
    {
        foreach ($this->users as $user) {
            if ($user->login()->equals($login)) {
                return $user;
            }
        }

        return null;
    }

    public function existsByLogin(Login $login): bool
    {
        return $this->findByLogin($login) !== null;
    }
}
