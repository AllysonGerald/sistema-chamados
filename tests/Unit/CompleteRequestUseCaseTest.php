<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Request\UseCases\CompleteRequestUseCase;
use App\Domain\Request\Entities\Request;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\Exceptions\NotFoundException;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\InMemoryRequestRepository;

final class CompleteRequestUseCaseTest extends TestCase
{
    private CompleteRequestUseCase $useCase;
    private InMemoryRequestRepository $requestRepository;

    protected function setUp(): void
    {
        $this->requestRepository = new InMemoryRequestRepository();
        $this->useCase = new CompleteRequestUseCase($this->requestRepository);
    }

    public function testRejectsNonExistentRequest(): void
    {
        $this->expectException(NotFoundException::class);

        $this->useCase->execute(999, 1);
    }

    public function testRejectsRequestFromAnotherUser(): void
    {
        $id = $this->requestRepository->save(new Request(null, 'Título válido', 'Descrição válida com dez chars', 1));

        $this->expectException(NotFoundException::class);

        $this->useCase->execute($id, 2);
    }

    public function testRejectsAlreadyCompletedRequest(): void
    {
        $id = $this->requestRepository->save(new Request(null, 'Título válido', 'Descrição válida com dez chars', 1));
        $this->useCase->execute($id, 1);

        $this->expectException(DomainException::class);

        $this->useCase->execute($id, 1);
    }

    public function testCompletesValidRequest(): void
    {
        $id = $this->requestRepository->save(new Request(null, 'Título válido', 'Descrição válida com dez chars', 1));

        $this->useCase->execute($id, 1);

        $completed = $this->requestRepository->findByIdAndUserId($id, 1);
        $this->assertSame('COMPLETED', $completed->status()->value);
        $this->assertNotNull($completed->completedAt());
    }
}
