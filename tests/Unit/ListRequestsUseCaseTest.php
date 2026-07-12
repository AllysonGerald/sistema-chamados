<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Request\UseCases\CompleteRequestUseCase;
use App\Application\Request\UseCases\CreateRequestUseCase;
use App\Application\Request\DTOs\CreateRequestInput;
use App\Application\Request\UseCases\ListRequestsUseCase;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\InMemoryRequestRepository;

final class ListRequestsUseCaseTest extends TestCase
{
    public function testOpenRequestsAlwaysComeBeforeCompletedOnes(): void
    {
        $repository = new InMemoryRequestRepository();
        $createRequest = new CreateRequestUseCase($repository);
        $completeRequest = new CompleteRequestUseCase($repository);
        $listRequests = new ListRequestsUseCase($repository);

        $firstId = $createRequest->execute(new CreateRequestInput('Primeira solicitação', 'Descrição válida com dez chars', 1));
        $secondId = $createRequest->execute(new CreateRequestInput('Segunda solicitação', 'Descrição válida com dez chars', 1));
        $thirdId = $createRequest->execute(new CreateRequestInput('Terceira solicitação', 'Descrição válida com dez chars', 1));

        // Conclui a solicitação mais recente (a terceira) de propósito, para
        // confirmar que a ordenação por status vence a ordenação por data.
        $completeRequest->execute($thirdId, 1);

        $list = $listRequests->execute(1);
        $statuses = array_map(static fn ($request) => $request->status()->value, $list);

        $this->assertSame(['OPEN', 'OPEN', 'COMPLETED'], $statuses);

        // Dentro do grupo "OPEN", a mais recente (segunda) continua vindo primeiro.
        $this->assertSame($secondId, $list[0]->id());
        $this->assertSame($firstId, $list[1]->id());
        $this->assertSame($thirdId, $list[2]->id());
    }
}
