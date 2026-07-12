<?php

declare(strict_types=1);

return [
    'driver' => 'pgsql',
    'host' => App\Support\Env::get('DB_HOST', 'localhost'),
    'port' => App\Support\Env::get('DB_PORT', '5432'),
    'database' => App\Support\Env::get('DB_NAME', 'sistema_chamados'),
    'username' => App\Support\Env::get('DB_USER', 'postgres'),
    'password' => App\Support\Env::get('DB_PASSWORD', ''),
];
