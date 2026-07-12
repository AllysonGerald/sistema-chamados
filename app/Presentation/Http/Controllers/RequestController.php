<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers;

use App\Application\Request\DTOs\CreateRequestInput;
use App\Application\Request\UseCases\CompleteRequestUseCase;
use App\Application\Request\UseCases\CreateRequestUseCase;
use App\Application\Request\UseCases\DeleteRequestUseCase;
use App\Application\Request\UseCases\ListRequestsUseCase;
use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Domain\Shared\Exceptions\NotFoundException;
use App\Domain\Shared\Exceptions\ValidationException;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

/**
 * Controller de solicitações (chamados internos).
 */
final class RequestController
{
    public function __construct(
        private readonly CreateRequestUseCase $createRequestUseCase,
        private readonly ListRequestsUseCase $listRequestsUseCase,
        private readonly CompleteRequestUseCase $completeRequestUseCase,
        private readonly DeleteRequestUseCase $deleteRequestUseCase,
        private readonly AuthSessionInterface $authSession,
    ) {
    }

    public function index(Request $request): Response
    {
        $requests = $this->listRequestsUseCase->execute($this->authSession->userId());

        $html = View::render('requests/index', [
            'requests' => $requests,
            'userName' => $this->authSession->userName(),
            'csrfField' => Csrf::field(),
            'flash' => Flash::pull(),
        ]);

        return Response::html($html);
    }

    public function showCreate(Request $request): Response
    {
        $html = View::render('requests/create', [
            'userName' => $this->authSession->userName(),
            'csrfField' => Csrf::field(),
            'errors' => Flash::pullErrors(),
            'oldInput' => Flash::pullOldInput(),
        ]);

        return Response::html($html);
    }

    public function store(Request $request): Response
    {
        try {
            $this->createRequestUseCase->execute(new CreateRequestInput(
                $request->input('title'),
                $request->input('description'),
                $this->authSession->userId(),
            ));

            Flash::success('Solicitação cadastrada com sucesso.');

            return Response::redirect('/solicitacoes');
        } catch (ValidationException $exception) {
            Flash::withErrors($exception->errors());
            Flash::withInput([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
            ]);

            return Response::redirect('/solicitacoes/cadastro');
        }
    }

    public function complete(Request $request): Response
    {
        try {
            $id = (int) $request->input('id');
            $this->completeRequestUseCase->execute($id, $this->authSession->userId());

            Flash::success('Solicitação concluída com sucesso.');
        } catch (ValidationException | NotFoundException $exception) {
            Flash::error($exception->getMessage());
        }

        return Response::redirect('/solicitacoes');
    }

    public function delete(Request $request): Response
    {
        try {
            $id = (int) $request->input('id');
            $this->deleteRequestUseCase->execute($id, $this->authSession->userId());

            Flash::success('Solicitação excluída com sucesso.');
        } catch (ValidationException | NotFoundException $exception) {
            Flash::error($exception->getMessage());
        }

        return Response::redirect('/solicitacoes');
    }
}
