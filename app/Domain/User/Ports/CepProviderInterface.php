<?php

declare(strict_types=1);

namespace App\Domain\User\Ports;

use App\Domain\User\ValueObjects\Cep;

interface CepProviderInterface
{
    /**
     * Verifica se o CEP existe de fato, consultando um provedor externo.
     *
     * @throws \App\Domain\Shared\Exceptions\InfrastructureException Se o
     *         provedor externo estiver indisponível.
     */
    public function exists(Cep $cep): bool;
}
