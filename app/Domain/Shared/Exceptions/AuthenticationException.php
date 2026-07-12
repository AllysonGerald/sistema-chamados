<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/**
 * Lançada quando a autenticação falha.
 *
 * A mensagem é sempre genérica por design — nunca deve revelar se o
 * usuário existe, se a senha está incorreta ou qualquer outro detalhe
 * que possa ajudar um atacante a enumerar contas válidas.
 */
class AuthenticationException extends DomainException
{
    private const GENERIC_MESSAGE = 'Usuário ou senha inválidos.';

    public function __construct()
    {
        parent::__construct(self::GENERIC_MESSAGE);
    }
}
