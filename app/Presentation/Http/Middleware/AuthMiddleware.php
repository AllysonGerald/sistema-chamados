<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;

/**
 * Protege rotas que exigem usuário autenticado, redirecionando
 * visitantes anônimos para a tela de login.
 */
final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly AuthSessionInterface $authSession)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if (!$this->authSession->check()) {
            return Response::redirect('/login');
        }

        return $next($request);
    }
}
