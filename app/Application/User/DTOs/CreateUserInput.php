<?php

declare(strict_types=1);

namespace App\Application\User\DTOs;

/**
 * DTO de entrada para cadastro de usuário. Carrega dados brutos vindos do
 * formulário HTTP, ainda não validados.
 */
final class CreateUserInput
{
    public function __construct(
        public readonly string $name,
        public readonly string $cep,
        public readonly string $login,
        public readonly string $password,
        public readonly string $passwordConfirmation,
    ) {
    }
}
