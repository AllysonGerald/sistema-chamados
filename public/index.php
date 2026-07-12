<?php

declare(strict_types=1);

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Infrastructure\Logging\FileLogger;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\Http\Router;
use App\Support\Env;

require dirname(__DIR__) . '/vendor/autoload.php';

$rootPath = dirname(__DIR__);

// 1. Carregar variáveis de ambiente
Env::load($rootPath . '/.env');

// 2. Timezone, sessão segura e cabeçalhos mínimos de segurança
(require $rootPath . '/bootstrap/app.php')();

// 3. Composition root: monta toda a árvore de dependências
$container = (require $rootPath . '/bootstrap/container.php')();

// 4. Rotas
$router = new Router();
(require $rootPath . '/routes/web.php')($router, $container);

// 5. Requisição e despacho
$request = Request::fromGlobals();

try {
    $response = $router->dispatch($request);
    $response->send();
} catch (\Throwable $exception) {
    /** @var FileLogger $logger */
    $logger = $container['logger'];

    if ($exception instanceof InfrastructureException || $exception instanceof DomainException) {
        $logger->error('Exceção de domínio não tratada.', ['message' => $exception->getMessage()]);
    } else {
        $logger->error('Exceção inesperada.', [
            'class' => get_class($exception),
            'message' => $exception->getMessage(),
        ]);
    }

    http_response_code(500);
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="UTF-8">'
        . '<title>Erro interno</title></head><body>'
        . '<h1>Ocorreu um erro inesperado.</h1>'
        . '<p>Tente novamente mais tarde.</p>'
        . '</body></html>';
}
