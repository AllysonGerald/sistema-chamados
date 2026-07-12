<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use App\Support\Logger;

/**
 * Adapter fino sobre App\Support\Logger, mantendo a camada de
 * infraestrutura explícita sobre onde os logs são gravados.
 */
final class FileLogger
{
    private readonly Logger $logger;

    public function __construct(string $logPath)
    {
        $this->logger = new Logger($logPath);
    }

    public function info(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }
}
