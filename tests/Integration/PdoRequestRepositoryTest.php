<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Domain\Request\Entities\Request;
use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Cep;
use App\Domain\User\ValueObjects\Login;
use App\Infrastructure\Persistence\PdoRequestRepository;
use App\Infrastructure\Persistence\PdoUserRepository;

final class PdoRequestRepositoryTest extends DatabaseTestCase
{
    private int $userId;
    private PdoRequestRepository $requestRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $userRepository = new PdoUserRepository($this->pdo);
        $this->userId = $userRepository->save(new User(
            null,
            'Usuário de Solicitações',
            Cep::fromInput('60175047'),
            Login::fromInput('solicitacoes.user'),
            password_hash('Senha123', PASSWORD_DEFAULT),
        ));

        $this->requestRepository = new PdoRequestRepository($this->pdo);
    }

    public function testCreatesRequest(): void
    {
        $id = $this->requestRepository->save(
            new Request(null, 'Título de teste', 'Descrição de teste com dez chars', $this->userId),
        );

        $this->assertGreaterThan(0, $id);
    }

    public function testListsRequestsByUser(): void
    {
        $this->requestRepository->save(new Request(null, 'Primeira', 'Descrição de teste com dez chars', $this->userId));
        $this->requestRepository->save(new Request(null, 'Segunda', 'Descrição de teste com dez chars', $this->userId));

        $list = $this->requestRepository->listByUserId($this->userId);

        $this->assertCount(2, $list);
    }

    public function testOpenRequestsComeBeforeCompletedOnes(): void
    {
        $openId = $this->requestRepository->save(
            new Request(null, 'Solicitação aberta', 'Descrição de teste com dez chars', $this->userId),
        );
        $toCompleteId = $this->requestRepository->save(
            new Request(null, 'Solicitação a concluir', 'Descrição de teste com dez chars', $this->userId),
        );

        $toComplete = $this->requestRepository->findByIdAndUserId($toCompleteId, $this->userId);
        $toComplete->complete();
        $this->requestRepository->update($toComplete);

        $list = $this->requestRepository->listByUserId($this->userId);

        $this->assertSame('OPEN', $list[0]->status()->value);
        $this->assertSame($openId, $list[0]->id());
        $this->assertSame('COMPLETED', $list[1]->status()->value);
    }

    public function testCompletesRequest(): void
    {
        $id = $this->requestRepository->save(
            new Request(null, 'Título de teste', 'Descrição de teste com dez chars', $this->userId),
        );

        $request = $this->requestRepository->findByIdAndUserId($id, $this->userId);
        $request->complete();
        $this->requestRepository->update($request);

        $updated = $this->requestRepository->findByIdAndUserId($id, $this->userId);
        $this->assertSame('COMPLETED', $updated->status()->value);
        $this->assertNotNull($updated->completedAt());
    }

    public function testDeletesRequest(): void
    {
        $id = $this->requestRepository->save(
            new Request(null, 'Título de teste', 'Descrição de teste com dez chars', $this->userId),
        );

        $deleted = $this->requestRepository->delete($id, $this->userId);

        $this->assertTrue($deleted);
        $this->assertNull($this->requestRepository->findByIdAndUserId($id, $this->userId));
    }
}
