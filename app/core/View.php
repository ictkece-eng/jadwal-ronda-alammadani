<?php

namespace App\Core;

final class View
{
    /**
     * @param array<string,mixed> $data
     */
    public static function render($view, array $data = array())
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($view);
            return;
        }

        extract($data, EXTR_SKIP);

        $baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

        $layout = __DIR__ . '/../views/layout.php';
        if (is_file($layout)) {
            $contentView = $viewFile;
            require $layout;
            // Ensure session is written after rendering
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            return;
        }

        require $viewFile;
        // Ensure session is written after rendering
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
    }
}
