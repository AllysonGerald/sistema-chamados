<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Support\Csrf;
use App\Support\Flash;

/**
 * Valida o token CSRF em todas as requisições POST.
 */
final class CsrfMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        if ($request->method() === 'POST') {
            $token = $request->input('_csrf_token');

            if (!Csrf::isValid($token)) {
                Flash::error('Sua sessão expirou ou o formulário é inválido. Tente novamente.');

                $referer = $request->server('HTTP_REFERER');

                return Response::redirect($referer !== null && $referer !== '' ? $referer : '/login');
            }
        }

        return $next($request);
    }
}
