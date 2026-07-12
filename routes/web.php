<?php

declare(strict_types=1);

use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\Http\Router;

/**
 * Define todas as rotas da aplicação (ver seção 16 da especificação).
 *
 * Nenhuma operação destrutiva ou de alteração de estado usa GET.
 *
 * @param array<string, object> $container
 */
return static function (Router $router, array $container): void {
    /** @var \App\Presentation\Http\Controllers\AuthController $authController */
    $authController = $container['authController'];
    /** @var \App\Presentation\Http\Controllers\UserController $userController */
    $userController = $container['userController'];
    /** @var \App\Presentation\Http\Controllers\RequestController $requestController */
    $requestController = $container['requestController'];

    $authMiddleware = [$container['authMiddleware']];
    $guestMiddleware = [$container['guestMiddleware']];
    $csrfMiddleware = [$container['csrfMiddleware']];

    $router->get('/', static function (Request $request) use ($container): Response {
        return $container['authSession']->check()
            ? Response::redirect('/solicitacoes')
            : Response::redirect('/login');
    });

    // Autenticação
    $router->get('/login', [$authController, 'showLogin'], $guestMiddleware);
    $router->post('/login', [$authController, 'login'], [...$guestMiddleware, ...$csrfMiddleware]);
    $router->post('/logout', [$authController, 'logout'], [...$authMiddleware, ...$csrfMiddleware]);

    // Cadastro de usuário
    $router->get('/cadastro', [$userController, 'showCreate'], $guestMiddleware);
    $router->post('/usuarios', [$userController, 'store'], [...$guestMiddleware, ...$csrfMiddleware]);

    // Solicitações
    $router->get('/solicitacoes', [$requestController, 'index'], $authMiddleware);
    $router->get('/solicitacoes/cadastro', [$requestController, 'showCreate'], $authMiddleware);
    $router->post('/solicitacoes', [$requestController, 'store'], [...$authMiddleware, ...$csrfMiddleware]);
    $router->post('/solicitacoes/concluir', [$requestController, 'complete'], [...$authMiddleware, ...$csrfMiddleware]);
    $router->post('/solicitacoes/excluir', [$requestController, 'delete'], [...$authMiddleware, ...$csrfMiddleware]);
};
