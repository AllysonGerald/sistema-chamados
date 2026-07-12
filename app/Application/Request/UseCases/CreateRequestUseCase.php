<?php

declare(strict_types=1);

namespace App\Application\Request\UseCases;

use App\Application\Request\DTOs\CreateRequestInput;
use App\Domain\Request\Entities\Request;
use App\Domain\Request\Repositories\RequestRepositoryInterface;
use App\Domain\Shared\Exceptions\ValidationException;

/**
 * Caso de uso: cadastro de solicitação, sempre vinculada ao usuário
 * autenticado, com status inicial OPEN.
 */
final class CreateRequestUseCase
{
    private const TITLE_MIN_LENGTH = 3;
    private const TITLE_MAX_LENGTH = 150;
    private const DESCRIPTION_MIN_LENGTH = 10;
    private const DESCRIPTION_MAX_LENGTH = 5000;

    public function __construct(
        private readonly RequestRepositoryInterface $requestRepository,
    ) {
    }

    public function execute(CreateRequestInput $input): int
    {
        $title = $this->validateTitle($input->title);
        $description = $this->validateDescription($input->description);

        $request = new Request(null, $title, $description, $input->userId);

        return $this->requestRepository->save($request);
    }

    private function validateTitle(string $rawTitle): string
    {
        $title = trim($rawTitle);
        $length = mb_strlen($title);

        if ($length === 0) {
            throw ValidationException::forField('title', 'Título é obrigatório.');
        }

        if ($length < self::TITLE_MIN_LENGTH || $length > self::TITLE_MAX_LENGTH) {
            throw ValidationException::forField(
                'title',
                sprintf(
                    'Título deve ter entre %d e %d caracteres.',
                    self::TITLE_MIN_LENGTH,
                    self::TITLE_MAX_LENGTH,
                ),
            );
        }

        return $title;
    }

    private function validateDescription(string $rawDescription): string
    {
        $description = trim($rawDescription);
        $length = mb_strlen($description);

        if ($length === 0) {
            throw ValidationException::forField('description', 'Descrição é obrigatória.');
        }

        if ($length < self::DESCRIPTION_MIN_LENGTH || $length > self::DESCRIPTION_MAX_LENGTH) {
            throw ValidationException::forField(
                'description',
                sprintf(
                    'Descrição deve ter entre %d e %d caracteres.',
                    self::DESCRIPTION_MIN_LENGTH,
                    self::DESCRIPTION_MAX_LENGTH,
                ),
            );
        }

        return $description;
    }
}
