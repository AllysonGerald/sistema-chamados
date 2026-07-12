<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Infrastructure\Logging\FileLogger;

/**
 * Fábrica de conexão PDO com PostgreSQL.
 *
 * Nunca expõe credenciais: em caso de falha, registra o erro no log
 * (sem a senha) e lança InfrastructureException com mensagem genérica.
 */
final class Connection
{
    private static ?\PDO $instance = null;

    /**
     * @param array{
     *     driver: string,
     *     host: string,
     *     port: string,
     *     database: string,
     *     username: string,
     *     password: string,
     * } $config
     */
    public static function make(array $config, ?FileLogger $logger = null): \PDO
    {
        if (self::$instance instanceof \PDO) {
            return self::$instance;
        }

        $dsn = sprintf(
            "%s:host=%s;port=%s;dbname=%s;options='--client_encoding=UTF8'",
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['database'],
        );

        try {
            self::$instance = new \PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false,
                ],
            );

            return self::$instance;
        } catch (\PDOException $exception) {
            $logger?->error('Falha ao conectar ao banco de dados.', [
                'host' => $config['host'],
                'database' => $config['database'],
            ]);

            throw new InfrastructureException(
                'Não foi possível conectar ao banco de dados. Tente novamente mais tarde.',
                $exception,
            );
        }
    }
}
