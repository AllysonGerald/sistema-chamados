<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Cep;
use App\Domain\User\ValueObjects\Login;
use App\Infrastructure\Persistence\PdoUserRepository;

final class PdoUserRepositoryTest extends DatabaseTestCase
{
    public function testInsertsUser(): void
    {
        $repository = new PdoUserRepository($this->pdo);

        $user = new User(
            null,
            'Usuário de Integração',
            Cep::fromInput('60175047'),
            Login::fromInput('integracao.user'),
            password_hash('Senha123', PASSWORD_DEFAULT),
        );

        $id = $repository->save($user);

        $this->assertGreaterThan(0, $id);
    }

    public function testFindsUserByLogin(): void
    {
        $repository = new PdoUserRepository($this->pdo);

        $login = Login::fromInput('busca.login');
        $repository->save(new User(
            null,
            'Usuário Busca',
            Cep::fromInput('60175047'),
            $login,
            password_hash('Senha123', PASSWORD_DEFAULT),
        ));

        $found = $repository->findByLogin($login);

        $this->assertNotNull($found);
        $this->assertSame('Usuário Busca', $found->name());
        $this->assertNull($repository->findByLogin(Login::fromInput('nao.existe')));
    }
}
