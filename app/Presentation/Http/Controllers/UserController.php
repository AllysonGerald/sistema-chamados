<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers;

use App\Application\User\DTOs\CreateUserInput;
use App\Application\User\UseCases\CreateUserUseCase;
use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

/**
 * Controller de cadastro de usuário.
 */
final class UserController
{
    public function __construct(
        private readonly CreateUserUseCase $createUserUseCase,
    ) {
    }

    public function showCreate(Request $request): Response
    {
        $html = View::render('users/create', [
            'csrfField' => Csrf::field(),
            'errors' => Flash::pullErrors(),
            'oldInput' => Flash::pullOldInput(),
            'flash' => Flash::pull(),
        ], 'layouts/auth');

        return Response::html($html);
    }

    public function store(Request $request): Response
    {
        $input = new CreateUserInput(
            $request->input('name'),
            $request->input('cep'),
            $request->input('login'),
            $request->input('password'),
            $request->input('password_confirmation'),
        );

        try {
            $this->createUserUseCase->execute($input);

            Flash::success('Usuário cadastrado com sucesso. Faça login para continuar.');

            return Response::redirect('/login');
        } catch (ValidationException $exception) {
            Flash::withErrors($exception->errors());
            Flash::withInput([
                'name' => $request->input('name'),
                'cep' => $request->input('cep'),
                'login' => $request->input('login'),
            ]);

            return Response::redirect('/cadastro');
        } catch (InfrastructureException $exception) {
            Flash::error($exception->getMessage());
            Flash::withInput([
                'name' => $request->input('name'),
                'cep' => $request->input('cep'),
                'login' => $request->input('login'),
            ]);

            return Response::redirect('/cadastro');
        }
    }
}
