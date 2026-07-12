<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Domain\Shared\Exceptions\AuthenticationException;
use App\Domain\User\Entities\User;

/**
 * Sessão de autenticação fake, mantida em memória.
 */
final class FakeAuthSession implements AuthSessionInterface
{
    private ?int $userId = null;
    private ?string $userName = null;

    public function login(User $user): void
    {
        $this->userId = $user->id();
        $this->userName = $user->name();
    }

    public function logout(): void
    {
        $this->userId = null;
        $this->userName = null;
    }

    public function check(): bool
    {
        return $this->userId !== null;
    }

    public function userId(): int
    {
        if ($this->userId === null) {
            throw new AuthenticationException();
        }

        return $this->userId;
    }

    public function userName(): string
    {
        if ($this->userName === null) {
            throw new AuthenticationException();
        }

        return $this->userName;
    }
}
