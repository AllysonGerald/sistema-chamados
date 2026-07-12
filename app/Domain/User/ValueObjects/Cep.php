<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use App\Domain\Shared\Exceptions\ValidationException;

/**
 * Value Object imutável que representa um CEP válido (formato).
 *
 * Responsável apenas por normalizar e validar o formato do CEP
 * (oito dígitos numéricos). A existência real do CEP é responsabilidade
 * do CepProviderInterface (ViaCEP), não deste Value Object.
 */
final class Cep
{
    private const LENGTH = 8;

    private readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function fromInput(string $rawValue): self
    {
        $digitsOnly = preg_replace('/\D/', '', $rawValue) ?? '';

        if (strlen($digitsOnly) !== self::LENGTH) {
            throw ValidationException::forField(
                'cep',
                'CEP deve conter exatamente oito dígitos.',
            );
        }

        return new self($digitsOnly);
    }

    /**
     * Valor interno, sem máscara (ex: "60175047").
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * Valor formatado com máscara (ex: "60175-047").
     */
    public function formatted(): string
    {
        return substr($this->value, 0, 5) . '-' . substr($this->value, 5);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
