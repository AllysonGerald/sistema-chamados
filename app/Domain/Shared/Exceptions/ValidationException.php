<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/**
 * Lançada quando dados de entrada violam regras de validação do domínio.
 *
 * Carrega uma lista de erros por campo, para que a camada de apresentação
 * possa exibi-los de volta ao usuário sem expor detalhes técnicos.
 */
class ValidationException extends DomainException
{
    /**
     * @var array<string, string>
     */
    private readonly array $errors;

    /**
     * @param array<string, string> $errors Mapa campo => mensagem.
     */
    public function __construct(array $errors, string $message = 'Dados inválidos.')
    {
        parent::__construct($message);

        $this->errors = $errors;
    }

    public static function forField(string $field, string $message): self
    {
        return new self([$field => $message], $message);
    }

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        $values = array_values($this->errors);

        return $values[0] ?? null;
    }
}
