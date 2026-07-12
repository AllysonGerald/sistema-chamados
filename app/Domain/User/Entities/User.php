<?php

declare(strict_types=1);

namespace App\Domain\User\Entities;

use App\Domain\User\ValueObjects\Cep;
use App\Domain\User\ValueObjects\Login;

/**
 * Entidade de domínio User.
 *
 * Regra de arquitetura: esta classe NUNCA deve acessar banco de dados,
 * sessão, HTTP ou o serviço ViaCEP. Apenas representa o estado e as
 * invariantes do usuário.
 */
final class User
{
    public function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly Cep $cep,
        private readonly Login $login,
        private readonly string $passwordHash,
        private readonly \DateTimeImmutable $createdAt = new \DateTimeImmutable(),
    ) {
    }

    /**
     * Cria uma nova instância com o ID atribuído após a persistência.
     */
    public function withId(int $id): self
    {
        return new self(
            $id,
            $this->name,
            $this->cep,
            $this->login,
            $this->passwordHash,
            $this->createdAt,
        );
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function cep(): Cep
    {
        return $this->cep;
    }

    public function login(): Login
    {
        return $this->login;
    }

    public function passwordHash(): string
    {
        return $this->passwordHash;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
