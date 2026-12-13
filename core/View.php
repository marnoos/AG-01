<?php

declare(strict_types=1);

namespace Core;

use RuntimeException;

/**
 * View Renderer OOP dengan dukungan Layout & Template PHP.
 */
class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): string
    {
        $viewFile = VIEW_PATH . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $view) . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View tidak ditemukan: {$viewFile}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        $layoutFile = VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout tidak ditemukan: {$layoutFile}");
        }

        ob_start();
        require $layoutFile;
        return (string) ob_get_clean();
    }
}
