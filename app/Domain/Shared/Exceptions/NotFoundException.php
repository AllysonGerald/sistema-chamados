<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/**
 * Lançada quando um recurso solicitado não existe ou não pertence
 * ao usuário autenticado (evitando vazar a existência de registros alheios).
 */
class NotFoundException extends DomainException
{
    public function __construct(string $message = 'Registro não encontrado.')
    {
        parent::__construct($message);
    }
}
