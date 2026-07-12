<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Mensagens "flash" (sucesso/erro/aviso) que sobrevivem a um único redirect,
 * armazenadas na sessão e consumidas na próxima requisição.
 */
final class Flash
{
    private const SESSION_KEY = '_flash';

    private function __construct()
    {
    }

    public static function success(string $message): void
    {
        self::set('success', $message);
    }

    public static function error(string $message): void
    {
        self::set('error', $message);
    }

    private static function set(string $type, string $message): void
    {
        $_SESSION[self::SESSION_KEY][$type][] = $message;
    }

    /**
     * Retorna e remove todas as mensagens flash pendentes.
     *
     * @return array<string, string[]>
     */
    public static function pull(): array
    {
        $messages = $_SESSION[self::SESSION_KEY] ?? [];
        unset($_SESSION[self::SESSION_KEY]);

        return $messages;
    }

    /**
     * @return array<string, string> Mapa campo => mensagem de validação.
     */
    public static function pullErrors(): array
    {
        $errors = $_SESSION['_flash_errors'] ?? [];
        unset($_SESSION['_flash_errors']);

        return $errors;
    }

    /**
     * @param array<string, string> $errors
     */
    public static function withErrors(array $errors): void
    {
        $_SESSION['_flash_errors'] = $errors;
    }

    /**
     * Preserva os valores de um formulário para repopular após erro
     * de validação, sem nunca guardar campos sensíveis (senha).
     *
     * @param array<string, string> $input
     */
    public static function withInput(array $input): void
    {
        $_SESSION['_flash_old_input'] = $input;
    }

    /**
     * @return array<string, string>
     */
    public static function pullOldInput(): array
    {
        $input = $_SESSION['_flash_old_input'] ?? [];
        unset($_SESSION['_flash_old_input']);

        return $input;
    }
}
