<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Utilitário estático para carregar e ler variáveis de ambiente do
 * arquivo .env, sem dependências externas.
 */
final class Env
{
    /**
     * @var array<string, string>
     */
    private static array $variables = [];

    private static bool $loaded = false;

    private function __construct()
    {
    }

    public static function load(string $path): void
    {
        if (self::$loaded) {
            return;
        }

        if (is_file($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $line = trim($line);

                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }

                if (!str_contains($line, '=')) {
                    continue;
                }

                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                $value = trim($value, "\"'");

                self::$variables[$key] = $value;

                if (getenv($key) === false) {
                    putenv("{$key}={$value}");
                }
            }
        }

        self::$loaded = true;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, self::$variables)) {
            return self::$variables[$key];
        }

        $value = getenv($key);

        if ($value !== false) {
            return $value;
        }

        return $default;
    }
}
