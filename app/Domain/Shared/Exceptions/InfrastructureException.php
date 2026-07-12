<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/**
 * Lançada quando um componente de infraestrutura falha (banco de dados,
 * serviço externo como o ViaCEP, sistema de arquivos, etc).
 *
 * A mensagem exposta ao usuário deve ser sempre genérica; os detalhes
 * técnicos (SQLSTATE, stack trace, resposta HTTP) devem ir apenas para o log.
 */
class InfrastructureException extends DomainException
{
    public function __construct(
        string $message = 'Ocorreu um erro inesperado. Tente novamente mais tarde.',
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
