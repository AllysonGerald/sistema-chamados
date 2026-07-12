<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Escreve mensagens de log em arquivo, no formato:
 * [2026-07-11 10:20:13] ERROR Falha ao consultar ViaCEP {"cep":"60175047"}
 *
 * Nunca deve receber dados sensíveis (senha, hash, token CSRF, cookie,
 * session id) no contexto — é responsabilidade de quem chama garantir isso.
 */
final class Logger
{
    public function __construct(private readonly string $logPath)
    {
    }

    public function info(string $message, array $context = []): void
    {
        $this->write('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->write('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    private function write(string $level, string $message, array $context): void
    {
        $directory = dirname($this->logPath);

        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $timestamp = (new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $contextJson = $context === [] ? '' : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        $line = sprintf('[%s] %s %s%s%s', $timestamp, $level, $message, $contextJson, PHP_EOL);

        @file_put_contents($this->logPath, $line, FILE_APPEND | LOCK_EX);
    }
}
