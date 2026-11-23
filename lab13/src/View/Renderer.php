<?php
declare(strict_types=1);

namespace App\View;

use RuntimeException;

final readonly class Renderer
{
    public function __construct(private string $basePath) {}

    public function render(string $template, array $data = []): string
    {
        $file = $this->basePath . '/' . ltrim($template, '/') . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Template not found: {$template}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;
        $content = (string) ob_get_clean();

        $layoutFile = $this->basePath . '/layout.php';
        if (!is_file($layoutFile)) {
            return $content;
        }

        ob_start();
        require $layoutFile;
        return (string) ob_get_clean();
    }
}