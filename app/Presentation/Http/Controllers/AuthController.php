<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers;

use App\Application\Auth\DTOs\LoginInput;
use App\Application\Auth\UseCases\AuthenticateUserUseCase;
use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Domain\Shared\Exceptions\AuthenticationException;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

/**
 * Controller de autenticação.
 *
 * Não contém regra de negócio: apenas lê a entrada HTTP, delega ao
 * caso de uso e traduz o resultado em flash message + redirecionamento
 * ou renderização de view.
 */
final class AuthController
{
    public function __construct(
        private readonly AuthenticateUserUseCase $authenticateUserUseCase,
        private readonly AuthSessionInterface $authSession,
    ) {
    }

    public function showLogin(Request $request): Response
    {
        $html = View::render('auth/login', [
            'csrfField' => Csrf::field(),
            'errors' => Flash::pullErrors(),
            'oldInput' => Flash::pullOldInput(),
            'flash' => Flash::pull(),
        ], 'layouts/auth');

        return Response::html($html);
    }

    public function login(Request $request): Response
    {
        try {
            $this->authenticateUserUseCase->execute(new LoginInput(
                $request->input('login'),
                $request->input('password'),
            ));

            return Response::redirect('/solicitacoes');
        } catch (ValidationException | AuthenticationException $exception) {
            $message = $exception instanceof ValidationException
                ? ($exception->firstError() ?? 'Usuário ou senha inválidos.')
                : $exception->getMessage();

            Flash::error($message);
            Flash::withInput(['login' => $request->input('login')]);

            return Response::redirect('/login');
        }
    }

    public function logout(Request $request): Response
    {
        $this->authSession->logout();

        return Response::redirect('/login');
    }
}
