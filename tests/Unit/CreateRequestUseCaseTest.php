<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Request\DTOs\CreateRequestInput;
use App\Application\Request\UseCases\CreateRequestUseCase;
use App\Domain\Request\Enums\RequestStatus;
use App\Domain\Shared\Exceptions\ValidationException;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\InMemoryRequestRepository;

final class CreateRequestUseCaseTest extends TestCase
{
    private CreateRequestUseCase $useCase;
    private InMemoryRequestRepository $requestRepository;

    protected function setUp(): void
    {
        $this->requestRepository = new InMemoryRequestRepository();
        $this->useCase = new CreateRequestUseCase($this->requestRepository);
    }

    public function testRejectsEmptyTitle(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateRequestInput('', 'Descrição válida com dez chars', 1));
    }

    public function testRejectsShortTitle(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateRequestInput('ab', 'Descrição válida com dez chars', 1));
    }

    public function testRejectsShortDescription(): void
    {
        $this->expectException(ValidationException::class);

        $this->useCase->execute(new CreateRequestInput('Título válido', 'curta', 1));
    }

    public function testCreatesRequestWithValidData(): void
    {
        $id = $this->useCase->execute(new CreateRequestInput('Título válido', 'Descrição válida com dez chars', 1));

        $this->assertGreaterThan(0, $id);

        $created = $this->requestRepository->findByIdAndUserId($id, 1);
        $this->assertNotNull($created);
        $this->assertSame(RequestStatus::OPEN, $created->status());
    }
}
