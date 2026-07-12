<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;

/**
 * Protege rotas exclusivas de visitantes (login, cadastro), redirecionando
 * usuários já autenticados para a listagem de solicitações.
 */
final class GuestMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly AuthSessionInterface $authSession)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if ($this->authSession->check()) {
            return Response::redirect('/solicitacoes');
        }

        return $next($request);
    }
}
