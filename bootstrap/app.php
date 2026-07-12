<?php

declare(strict_types=1);

use App\Support\Env;

/**
 * Bootstrap inicial da aplicação: timezone, sessão segura e
 * cabeçalhos mínimos de segurança. Chamado pelo front controller.
 */
return static function (): void {
    date_default_timezone_set(Env::get('APP_TIMEZONE', 'America/Fortaleza'));

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
    ]);

    session_name(Env::get('SESSION_NAME', 'internal_ticket_session'));

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
};
