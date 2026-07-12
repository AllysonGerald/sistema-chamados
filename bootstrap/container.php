<?php

declare(strict_types=1);

use App\Application\Auth\UseCases\AuthenticateUserUseCase;
use App\Application\Request\UseCases\CompleteRequestUseCase;
use App\Application\Request\UseCases\CreateRequestUseCase;
use App\Application\Request\UseCases\DeleteRequestUseCase;
use App\Application\Request\UseCases\ListRequestsUseCase;
use App\Application\User\UseCases\CreateUserUseCase;
use App\Infrastructure\Cep\ViaCepAdapter;
use App\Infrastructure\Database\Connection;
use App\Infrastructure\Logging\FileLogger;
use App\Infrastructure\Persistence\PdoRequestRepository;
use App\Infrastructure\Persistence\PdoUserRepository;
use App\Infrastructure\Security\NativePasswordHasher;
use App\Infrastructure\Security\SessionAuth;
use App\Presentation\Http\Controllers\AuthController;
use App\Presentation\Http\Controllers\RequestController;
use App\Presentation\Http\Controllers\UserController;
use App\Presentation\Http\Middleware\AuthMiddleware;
use App\Presentation\Http\Middleware\CsrfMiddleware;
use App\Presentation\Http\Middleware\GuestMiddleware;
use App\Support\Env;

/**
 * Composition Root da aplicação.
 *
 * Único ponto do sistema onde implementações concretas de infraestrutura
 * são conectadas aos contratos (ports) exigidos pela camada de aplicação.
 * Nenhuma outra parte do código deve instanciar estas classes diretamente.
 *
 * @return array<string, object>
 */
return static function (): array {
    $rootPath = dirname(__DIR__);

    $databaseConfig = require $rootPath . '/config/database.php';
    $appConfig = require $rootPath . '/config/app.php';

    $logger = new FileLogger($rootPath . '/' . $appConfig['log_path']);

    $pdo = Connection::make($databaseConfig, $logger);

    // Repositórios (adapters do domínio de persistência)
    $userRepository = new PdoUserRepository($pdo, $logger);
    $requestRepository = new PdoRequestRepository($pdo, $logger);

    // Adapters de infraestrutura
    $cepProvider = new ViaCepAdapter(
        $appConfig['viacep']['base_url'],
        $appConfig['viacep']['connect_timeout'],
        $appConfig['viacep']['total_timeout'],
        $logger,
    );
    $passwordHasher = new NativePasswordHasher();
    $authSession = new SessionAuth();

    // Casos de uso
    $createUserUseCase = new CreateUserUseCase($userRepository, $cepProvider, $passwordHasher);
    $authenticateUserUseCase = new AuthenticateUserUseCase($userRepository, $passwordHasher, $authSession);
    $createRequestUseCase = new CreateRequestUseCase($requestRepository);
    $listRequestsUseCase = new ListRequestsUseCase($requestRepository);
    $completeRequestUseCase = new CompleteRequestUseCase($requestRepository);
    $deleteRequestUseCase = new DeleteRequestUseCase($requestRepository);

    // Controllers
    $authController = new AuthController($authenticateUserUseCase, $authSession);
    $userController = new UserController($createUserUseCase);
    $requestController = new RequestController(
        $createRequestUseCase,
        $listRequestsUseCase,
        $completeRequestUseCase,
        $deleteRequestUseCase,
        $authSession,
    );

    // Middlewares
    $authMiddleware = new AuthMiddleware($authSession);
    $guestMiddleware = new GuestMiddleware($authSession);
    $csrfMiddleware = new CsrfMiddleware();

    return [
        'logger' => $logger,
        'authSession' => $authSession,
        'authController' => $authController,
        'userController' => $userController,
        'requestController' => $requestController,
        'authMiddleware' => $authMiddleware,
        'guestMiddleware' => $guestMiddleware,
        'csrfMiddleware' => $csrfMiddleware,
    ];
};
