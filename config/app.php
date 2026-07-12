<?php

declare(strict_types=1);

return [
    'name' => App\Support\Env::get('APP_NAME', 'Sistema de Chamados'),
    'env' => App\Support\Env::get('APP_ENV', 'production'),
    'debug' => App\Support\Env::get('APP_DEBUG', 'false') === 'true',
    'url' => App\Support\Env::get('APP_URL', 'http://localhost:8000'),
    'timezone' => App\Support\Env::get('APP_TIMEZONE', 'America/Fortaleza'),

    'session_name' => App\Support\Env::get('SESSION_NAME', 'internal_ticket_session'),

    'log_path' => App\Support\Env::get('LOG_PATH', 'storage/logs/app.log'),

    'viacep' => [
        'base_url' => App\Support\Env::get('VIACEP_BASE_URL', 'https://viacep.com.br/ws'),
        'connect_timeout' => (int) App\Support\Env::get('VIACEP_CONNECT_TIMEOUT', '3'),
        'total_timeout' => (int) App\Support\Env::get('VIACEP_TOTAL_TIMEOUT', '5'),
    ],
];
