<?php

declare(strict_types=1);

namespace App\Domain\User\Repositories;

use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Login;

interface UserRepositoryInterface
{
    /**
     * Persiste um novo usuário e retorna o ID gerado.
     */
    public function save(User $user): int;

    public function findByLogin(Login $login): ?User;

    public function existsByLogin(Login $login): bool;
}
