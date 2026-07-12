<?php

declare(strict_types=1);

namespace App\Application\Auth\DTOs;

/**
 * DTO de entrada para autenticação. Carrega dados brutos vindos do
 * formulário HTTP, ainda não validados.
 */
final class LoginInput
{
    public function __construct(
        public readonly string $login,
        public readonly string $password,
    ) {
    }
}
