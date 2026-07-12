<?php

declare(strict_types=1);

namespace App\Domain\Auth\Ports;

use App\Domain\User\Entities\User;

interface AuthSessionInterface
{
    public function login(User $user): void;

    public function logout(): void;

    public function check(): bool;

    public function userId(): int;

    public function userName(): string;
}
