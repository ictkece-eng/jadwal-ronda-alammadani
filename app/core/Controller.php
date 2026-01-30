<?php

namespace App\Core;

abstract class Controller
{
    /**
     * @param array<string,mixed> $data
     */
    protected function view($view, array $data = array())
    {
        View::render($view, $data);
    }

    /**
     * Alias for view() - for compatibility
     */
    protected function render($view, array $data = array())
    {
        $this->view($view, $data);
    }

    protected function redirect($path)
    {
        $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
        if (is_string($path) && strlen($path) > 0 && $path[0] === '/') {
            $path = $base . $path;
        }
        
        // Ensure session is written before redirect (important for serverless)
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        
        http_response_code(302);
        header('Location: ' . $path);
        exit;
    }

    /**
     * Set flash error message
     */
    protected function flashError($message)
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash_error'] = $message;
        }
    }

    /**
     * Set flash success message
     */
    protected function flashSuccess($message)
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash_success'] = $message;
        }
    }
}
