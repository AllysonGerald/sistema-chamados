<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Request\UseCases\DeleteRequestUseCase;
use App\Domain\Request\Entities\Request;
use App\Domain\Shared\Exceptions\NotFoundException;
use App\Domain\Shared\Exceptions\ValidationException;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\InMemoryRequestRepository;

final class DeleteRequestUseCaseTest extends TestCase
{
    private DeleteRequestUseCase $useCase;
    private InMemoryRequestRepository $requestRepository;

    protected function setUp(): void
    {
        $this->requestRepository = new InMemoryRequestRepository();
        $this->useCase = new DeleteRequestUseCase($this->requestRepository);
    }

    public function testRejectsInvalidId(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(0, 1);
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

    public function testDeletesValidRequest(): void
    {
        $id = $this->requestRepository->save(new Request(null, 'Título válido', 'Descrição válida com dez chars', 1));

        $this->useCase->execute($id, 1);

        $this->assertNull($this->requestRepository->findByIdAndUserId($id, 1));
    }
}
