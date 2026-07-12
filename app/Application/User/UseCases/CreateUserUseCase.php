<?php

declare(strict_types=1);

namespace App\Application\User\UseCases;

use App\Application\User\DTOs\CreateUserInput;
use App\Domain\Auth\Ports\PasswordHasherInterface;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Domain\User\Entities\User;
use App\Domain\User\Ports\CepProviderInterface;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Cep;
use App\Domain\User\ValueObjects\Login;

/**
 * Caso de uso: cadastro de novo usuário.
 *
 * Fluxo: valida nome, cria e confirma o CEP junto ao ViaCEP, cria e
 * verifica a duplicidade do login, valida a senha e sua confirmação,
 * gera o hash e persiste o usuário.
 */
final class CreateUserUseCase
{
    private const NAME_MIN_LENGTH = 3;
    private const NAME_MAX_LENGTH = 150;
    private const PASSWORD_MIN_LENGTH = 8;

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly CepProviderInterface $cepProvider,
        private readonly PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(CreateUserInput $input): int
    {
        $name = $this->validateName($input->name);

        $cep = Cep::fromInput($input->cep);

        if (!$this->cepProvider->exists($cep)) {
            throw ValidationException::forField('cep', 'CEP não encontrado.');
        }

        $login = Login::fromInput($input->login);

        if ($this->userRepository->existsByLogin($login)) {
            throw ValidationException::forField('login', 'Este login já está em uso.');
        }

        $this->validatePassword($input->password);

        if ($input->password !== $input->passwordConfirmation) {
            throw ValidationException::forField(
                'password_confirmation',
                'A confirmação de senha não corresponde à senha informada.',
            );
        }

        $passwordHash = $this->passwordHasher->hash($input->password);

        $user = new User(null, $name, $cep, $login, $passwordHash);

        return $this->userRepository->save($user);
    }

    private function validateName(string $rawName): string
    {
        $name = trim($rawName);
        $length = mb_strlen($name);

        if ($length === 0) {
            throw ValidationException::forField('name', 'Nome é obrigatório.');
        }

        if ($length < self::NAME_MIN_LENGTH || $length > self::NAME_MAX_LENGTH) {
            throw ValidationException::forField(
                'name',
                sprintf(
                    'Nome deve ter entre %d e %d caracteres.',
                    self::NAME_MIN_LENGTH,
                    self::NAME_MAX_LENGTH,
                ),
            );
        }

        return $name;
    }

    private function validatePassword(string $password): void
    {
        if ($password === '') {
            throw ValidationException::forField('password', 'Senha é obrigatória.');
        }

        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            throw ValidationException::forField(
                'password',
                sprintf('Senha deve ter no mínimo %d caracteres.', self::PASSWORD_MIN_LENGTH),
            );
        }

        if (preg_match('/[A-Za-z]/', $password) !== 1) {
            throw ValidationException::forField('password', 'Senha deve conter pelo menos uma letra.');
        }

        if (preg_match('/[0-9]/', $password) !== 1) {
            throw ValidationException::forField('password', 'Senha deve conter pelo menos um número.');
        }
    }
}
