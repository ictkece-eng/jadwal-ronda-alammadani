<?php

namespace App\Core;

final class Router
{
    /** @var array<string,array<string,callable>> */
    private $routes = array(
        'GET' => array(),
        'POST' => array(),
    );

    public function get($path, callable $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, callable $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch($method, $uriPath, $basePath = '')
    {
        $path = $this->normalizePath($uriPath);

        if ($basePath !== '') {
            $basePath = rtrim($basePath, '/');
            if ($this->startsWith($path, $basePath)) {
                $path = substr($path, strlen($basePath));
                $path = $this->normalizePath($path);
            }
        }

        $handler = isset($this->routes[$method][$path]) ? $this->routes[$method][$path] : null;
        if (!$handler) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        $handler();
    }

    private function normalizePath($path)
    {
        $path = '/' . ltrim($path, '/');
        $tmp = preg_replace('#/+#', '/', $path);
        if ($tmp !== null) {
            $path = $tmp;
        }
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }
        return $path;
    }

    private function startsWith($haystack, $needle)
    {
        return $needle === '' || substr($haystack, 0, strlen($needle)) === $needle;
    }
}
