<?php

declare(strict_types=1);

namespace App\Application\Auth\UseCases;

use App\Application\Auth\DTOs\LoginInput;
use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Domain\Auth\Ports\PasswordHasherInterface;
use App\Domain\Shared\Exceptions\AuthenticationException;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Login;

/**
 * Caso de uso: autenticação de usuário.
 *
 * Por design, toda falha (usuário inexistente ou senha incorreta) resulta
 * na mesma AuthenticationException com mensagem genérica, para não revelar
 * se um determinado login existe na base.
 */
final class AuthenticateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PasswordHasherInterface $passwordHasher,
        private readonly AuthSessionInterface $authSession,
    ) {
    }

    public function execute(LoginInput $input): void
    {
        if (trim($input->login) === '' || $input->password === '') {
            throw ValidationException::forField('login', 'Usuário e senha são obrigatórios.');
        }

        try {
            $login = Login::fromInput($input->login);
        } catch (ValidationException) {
            // Formato de login inválido também resulta em credenciais inválidas,
            // nunca revelando o motivo específico da falha.
            throw new AuthenticationException();
        }

        $user = $this->userRepository->findByLogin($login);

        if ($user === null || !$this->passwordHasher->verify($input->password, $user->passwordHash())) {
            throw new AuthenticationException();
        }

        $this->authSession->login($user);
    }
}
