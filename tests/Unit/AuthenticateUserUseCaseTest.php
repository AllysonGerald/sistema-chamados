<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Auth\DTOs\LoginInput;
use App\Application\Auth\UseCases\AuthenticateUserUseCase;
use App\Application\User\DTOs\CreateUserInput;
use App\Application\User\UseCases\CreateUserUseCase;
use App\Domain\Shared\Exceptions\AuthenticationException;
use App\Infrastructure\Security\NativePasswordHasher;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\FakeAuthSession;
use Tests\Fakes\FakeCepProvider;
use Tests\Fakes\InMemoryUserRepository;

final class AuthenticateUserUseCaseTest extends TestCase
{
    private AuthenticateUserUseCase $useCase;
    private FakeAuthSession $authSession;

    protected function setUp(): void
    {
        $userRepository = new InMemoryUserRepository();
        $hasher = new NativePasswordHasher();

        (new CreateUserUseCase($userRepository, new FakeCepProvider(), $hasher))
            ->execute(new CreateUserInput('Usuario Teste', '60175047', 'usuario.teste', 'Senha123', 'Senha123'));

        $this->authSession = new FakeAuthSession();
        $this->useCase = new AuthenticateUserUseCase($userRepository, $hasher, $this->authSession);
    }

    public function testRejectsNonExistentUser(): void
    {
        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Usuário ou senha inválidos.');

        $this->useCase->execute(new LoginInput('nao.existe', 'Senha123'));
    }

    public function testRejectsIncorrectPassword(): void
    {
        $this->expectException(AuthenticationException::class);

        $this->useCase->execute(new LoginInput('usuario.teste', 'SenhaErrada1'));
    }

    public function testAuthenticatesWithValidCredentials(): void
    {
        $this->useCase->execute(new LoginInput('usuario.teste', 'Senha123'));

        $this->assertTrue($this->authSession->check());
        $this->assertSame('Usuario Teste', $this->authSession->userName());
    }
}
