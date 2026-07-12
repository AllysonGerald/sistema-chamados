<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Domain\User\Ports\CepProviderInterface;
use App\Domain\User\ValueObjects\Cep;

/**
 * Provedor de CEP fake: qualquer CEP é considerado existente, exceto
 * os explicitamente marcados como inexistentes.
 */
final class FakeCepProvider implements CepProviderInterface
{
    /**
     * @param string[] $nonExistentCeps
     */
    public function __construct(private readonly array $nonExistentCeps = ['00000000'])
    {
    }

    public function exists(Cep $cep): bool
    {
        return !in_array($cep->value(), $this->nonExistentCeps, true);
    }
}
