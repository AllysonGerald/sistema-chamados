<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/**
 * Exceção base para todas as exceções de domínio da aplicação.
 *
 * Todas as exceções específicas do domínio (validação, autenticação,
 * não encontrado, infraestrutura) devem estender esta classe, permitindo
 * que a camada de apresentação capture um único tipo base quando necessário.
 */
class DomainException extends \RuntimeException
{
}
