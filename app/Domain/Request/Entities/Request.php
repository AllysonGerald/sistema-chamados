<?php

declare(strict_types=1);

namespace App\Domain\Request\Entities;

use App\Domain\Request\Enums\RequestStatus;
use App\Domain\Shared\Exceptions\DomainException;

/**
 * Entidade de domínio Request (solicitação/chamado interno).
 *
 * Concentra a regra de negócio de conclusão: uma solicitação já concluída
 * não pode ser concluída novamente.
 */
final class Request
{
    private RequestStatus $status;
    private ?\DateTimeImmutable $completedAt;

    public function __construct(
        private readonly ?int $id,
        private readonly string $title,
        private readonly string $description,
        private readonly int $userId,
        RequestStatus $status = RequestStatus::OPEN,
        private readonly \DateTimeImmutable $createdAt = new \DateTimeImmutable(),
        ?\DateTimeImmutable $completedAt = null,
    ) {
        $this->status = $status;
        $this->completedAt = $completedAt;
    }

    public function withId(int $id): self
    {
        $clone = new self(
            $id,
            $this->title,
            $this->description,
            $this->userId,
            $this->status,
            $this->createdAt,
            $this->completedAt,
        );

        return $clone;
    }

    /**
     * Marca a solicitação como concluída, preenchendo a data de conclusão.
     *
     * @throws DomainException Se a solicitação já estiver concluída.
     */
    public function complete(): void
    {
        if ($this->status === RequestStatus::COMPLETED) {
            throw new DomainException('Esta solicitação já foi concluída.');
        }

        $this->status = RequestStatus::COMPLETED;
        $this->completedAt = new \DateTimeImmutable();
    }

    public function belongsTo(int $userId): bool
    {
        return $this->userId === $userId;
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function userId(): int
    {
        return $this->userId;
    }

    public function status(): RequestStatus
    {
        return $this->status;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function completedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }
}
