<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Auth\Ports\PasswordHasherInterface;

/**
 * Implementação do hasher de senha usando as funções nativas do PHP
 * (bcrypt/argon2, conforme PASSWORD_DEFAULT). Nunca armazena senha em
 * texto puro.
 */
final class NativePasswordHasher implements PasswordHasherInterface
{
    public function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verify(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
