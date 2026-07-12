<?php

declare(strict_types=1);

namespace App\Presentation\Http;

/**
 * Encapsula a resposta HTTP: renderização de views ou redirecionamento.
 */
final class Response
{
    private function __construct(
        private readonly int $statusCode,
        private readonly string $body,
        private readonly ?string $redirectTo,
    ) {
    }

    public static function html(string $body, int $statusCode = 200): self
    {
        return new self($statusCode, $body, null);
    }

    public static function redirect(string $to): self
    {
        return new self(302, '', $to);
    }

    public function send(): void
    {
        if ($this->redirectTo !== null) {
            header('Location: ' . $this->redirectTo, true, 302);

            return;
        }

        http_response_code($this->statusCode);
        header('Content-Type: text/html; charset=UTF-8');
        echo $this->body;
    }
}
