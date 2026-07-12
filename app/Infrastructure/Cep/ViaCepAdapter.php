<?php

declare(strict_types=1);

namespace App\Infrastructure\Cep;

use App\Domain\Shared\Exceptions\InfrastructureException;
use App\Domain\User\Ports\CepProviderInterface;
use App\Domain\User\ValueObjects\Cep;
use App\Infrastructure\Logging\FileLogger;

/**
 * Consulta a existência de um CEP no serviço público ViaCEP via cURL.
 *
 * Diferencia claramente três cenários:
 *  - CEP existe: retorna true;
 *  - CEP não existe (ViaCEP responde com campo "erro"): retorna false;
 *  - Serviço indisponível/timeout/resposta inválida: lança InfrastructureException.
 */
final class ViaCepAdapter implements CepProviderInterface
{
    public function __construct(
        private readonly string $baseUrl = 'https://viacep.com.br/ws',
        private readonly int $connectTimeout = 3,
        private readonly int $totalTimeout = 5,
        private readonly ?FileLogger $logger = null,
    ) {
    }

    public function exists(Cep $cep): bool
    {
        $url = sprintf('%s/%s/json/', rtrim($this->baseUrl, '/'), $cep->value());

        $handle = curl_init($url);

        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_TIMEOUT => $this->totalTimeout,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
            CURLOPT_USERAGENT => 'sistema-chamados/1.0 (+internal ticket system)',
        ]);

        $response = curl_exec($handle);
        $errorNumber = curl_errno($handle);
        $errorMessage = curl_error($handle);
        $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        if ($errorNumber !== 0 || $response === false) {
            $this->logger?->error('Falha ao consultar ViaCEP.', [
                'cep' => $cep->value(),
                'curl_errno' => $errorNumber,
                'curl_error' => $errorMessage,
            ]);

            throw new InfrastructureException(
                'Não foi possível validar o CEP no momento. Tente novamente mais tarde.',
            );
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            $this->logger?->error('ViaCEP retornou status HTTP inesperado.', [
                'cep' => $cep->value(),
                'status' => $statusCode,
            ]);

            throw new InfrastructureException(
                'Não foi possível validar o CEP no momento. Tente novamente mais tarde.',
            );
        }

        $decoded = json_decode($response, true);

        if (!is_array($decoded)) {
            $this->logger?->error('ViaCEP retornou uma resposta em formato inválido.', [
                'cep' => $cep->value(),
            ]);

            throw new InfrastructureException(
                'Não foi possível validar o CEP no momento. Tente novamente mais tarde.',
            );
        }

        // ViaCEP retorna {"erro": true} (ou "true" como string) quando o CEP não existe.
        if (array_key_exists('erro', $decoded) && $decoded['erro'] !== false) {
            return false;
        }

        return isset($decoded['cep']);
    }
}
