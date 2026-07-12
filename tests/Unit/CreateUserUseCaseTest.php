<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\User\DTOs\CreateUserInput;
use App\Application\User\UseCases\CreateUserUseCase;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Infrastructure\Security\NativePasswordHasher;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\FakeCepProvider;
use Tests\Fakes\InMemoryUserRepository;

final class CreateUserUseCaseTest extends TestCase
{
    private CreateUserUseCase $useCase;
    private InMemoryUserRepository $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = new InMemoryUserRepository();
        $this->useCase = new CreateUserUseCase(
            $this->userRepository,
            new FakeCepProvider(['00000000']),
            new NativePasswordHasher(),
        );
    }

    public function testRejectsEmptyName(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateUserInput('', '60175047', 'login.valido', 'Senha123', 'Senha123'));
    }

    public function testRejectsInvalidCepFormat(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateUserInput('Nome Valido', '123', 'login.valido', 'Senha123', 'Senha123'));
    }

    public function testRejectsNonExistentCep(): void
    {
        try {
            $this->useCase->execute(new CreateUserInput('Nome Valido', '00000000', 'login.valido', 'Senha123', 'Senha123'));
            $this->fail('Deveria ter lançado ValidationException para CEP inexistente.');
        } catch (ValidationException $exception) {
            $this->assertSame('CEP não encontrado.', $exception->errors()['cep']);
        }
    }

    public function testRejectsDuplicateLogin(): void
    {
        $this->useCase->execute(new CreateUserInput('Primeiro', '60175047', 'duplicado', 'Senha123', 'Senha123'));

        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateUserInput('Segundo', '60175047', 'duplicado', 'Outra123', 'Outra123'));
    }

    public function testRejectsWeakPassword(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateUserInput('Nome Valido', '60175047', 'login.fraco', 'fraca', 'fraca'));
    }

    public function testRejectsPasswordConfirmationMismatch(): void
    {
        try {
            $this->useCase->execute(new CreateUserInput('Nome Valido', '60175047', 'login.mismatch', 'Senha123', 'Outra456'));
            $this->fail('Deveria ter lançado ValidationException para confirmação divergente.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password_confirmation', $exception->errors());
        }
    }

    public function testCreatesUserWithValidData(): void
    {
        $id = $this->useCase->execute(new CreateUserInput('Nome Valido', '60175047', 'login.valido', 'Senha123', 'Senha123'));

        $this->assertGreaterThan(0, $id);
        $this->assertTrue($this->userRepository->existsByLogin(\App\Domain\User\ValueObjects\Login::fromInput('login.valido')));
    }
}
