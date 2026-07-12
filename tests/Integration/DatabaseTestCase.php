<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

/**
 * Base para testes de integração que precisam de uma conexão PDO real
 * com PostgreSQL. Usa um banco de dados dedicado a testes, isolado do
 * banco de desenvolvimento.
 *
 * Configuração via variáveis de ambiente (com defaults sensatos):
 *   DB_TEST_HOST, DB_TEST_PORT, DB_TEST_DATABASE, DB_TEST_USER, DB_TEST_PASSWORD
 */
abstract class DatabaseTestCase extends TestCase
{
    protected \PDO $pdo;

    protected function setUp(): void
    {
        $host = getenv('DB_TEST_HOST') ?: 'localhost';
        $port = getenv('DB_TEST_PORT') ?: '5432';
        $database = getenv('DB_TEST_DATABASE') ?: 'sistema_chamados_test';
        $username = getenv('DB_TEST_USER') ?: 'postgres';
        $password = getenv('DB_TEST_PASSWORD') ?: 'postgres';

        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $database);

        $this->pdo = new \PDO($dsn, $username, $password, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $this->pdo->exec('TRUNCATE TABLE requests, users RESTART IDENTITY CASCADE');
    }
}
