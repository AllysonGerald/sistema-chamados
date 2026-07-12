<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Auth\Ports\AuthSessionInterface;
use App\Domain\Shared\Exceptions\AuthenticationException;
use App\Domain\User\Entities\User;

/**
 * Implementação de AuthSessionInterface baseada na sessão nativa do PHP.
 *
 * A configuração de cookies seguros e o start da sessão são feitos pelo
 * front controller (public/index.php), antes desta classe ser utilizada.
 */
final class SessionAuth implements AuthSessionInterface
{
    private const SESSION_KEY = 'auth';

    public function login(User $user): void
    {
        session_regenerate_id(true);

        $_SESSION[self::SESSION_KEY] = [
            'user_id' => $user->id(),
            'user_name' => $user->name(),
        ];
    }

    public function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly'],
            );
        }

        session_destroy();
    }

    public function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]['user_id']);
    }

    public function userId(): int
    {
        if (!$this->check()) {
            throw new AuthenticationException();
        }

        return (int) $_SESSION[self::SESSION_KEY]['user_id'];
    }

    public function userName(): string
    {
        if (!$this->check()) {
            throw new AuthenticationException();
        }

        return (string) $_SESSION[self::SESSION_KEY]['user_name'];
    }
}
