<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Motor de views simples baseado em PHP puro (sem template engine externa).
 *
 * Renderiza a view solicitada, captura o HTML gerado e injeta dentro do
 * layout escolhido através da variável $content.
 */
final class View
{
    private static string $basePath = __DIR__ . '/../Presentation/Views';

    public static function render(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $content = self::renderRaw($view, $data);

        if ($layout === null) {
            return $content;
        }

        $data['content'] = $content;

        return self::renderRaw($layout, $data);
    }

    /**
     * Renderiza uma view isolada, sem envolver em layout (útil para partials).
     */
    public static function renderRaw(string $view, array $data = []): string
    {
        $path = self::$basePath . '/' . $view . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException(sprintf('View "%s" não encontrada em %s.', $view, $path));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        include $path;

        return (string) ob_get_clean();
    }

    /**
     * Escapa uma string para saída segura em HTML (proteção contra XSS).
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}
