<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use App\Domain\Shared\Exceptions\ValidationException;

/**
 * Value Object imutável que representa um login normalizado.
 *
 * Regras: sem espaços externos, minúsculo, entre 4 e 100 caracteres,
 * sem espaços internos.
 */
final class Login
{
    private const MIN_LENGTH = 4;
    private const MAX_LENGTH = 100;

    private readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function fromInput(string $rawValue): self
    {
        $trimmed = trim($rawValue);
        $normalized = mb_strtolower($trimmed);

        if ($normalized === '') {
            throw ValidationException::forField('login', 'Login é obrigatório.');
        }

        if (preg_match('/\s/', $normalized) === 1) {
            throw ValidationException::forField('login', 'Login não pode conter espaços.');
        }

        $length = mb_strlen($normalized);

        if ($length < self::MIN_LENGTH || $length > self::MAX_LENGTH) {
            throw ValidationException::forField(
                'login',
                sprintf(
                    'Login deve ter entre %d e %d caracteres.',
                    self::MIN_LENGTH,
                    self::MAX_LENGTH,
                ),
            );
        }

        return new self($normalized);
    }

    public function value(): string
    {
        return $this->value;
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
