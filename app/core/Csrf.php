<?php

namespace App\Core;

final class Csrf
{
    private static function isHttps()
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        return false;
    }

    private static function setCsrfCookie($token)
    {
        if (!is_string($token) || $token === '') {
            return;
        }
        if (headers_sent()) {
            return;
        }

        $secure = self::isHttps();
        $path = '/';

        // PHP 5.6 compatibility: SameSite via path hack
        if (!defined('PHP_VERSION_ID') || PHP_VERSION_ID < 70300) {
            $path = $path . '; samesite=Lax';
        }

        // Session cookie (expire=0). HttpOnly true is fine because we don't need JS access.
        @setcookie('_csrf', $token, 0, $path, '', $secure, true);
    }

    public static function token()
    {
        // Prefer session token when available.
        if (isset($_SESSION['_csrf']) && is_string($_SESSION['_csrf']) && $_SESSION['_csrf'] !== '') {
            self::setCsrfCookie($_SESSION['_csrf']);
            return $_SESSION['_csrf'];
        }

        // If session is missing/unreliable (serverless), reuse cookie token if present.
        if (isset($_COOKIE['_csrf']) && is_string($_COOKIE['_csrf']) && $_COOKIE['_csrf'] !== '') {
            $_SESSION['_csrf'] = $_COOKIE['_csrf'];
            self::setCsrfCookie($_COOKIE['_csrf']);
            return $_COOKIE['_csrf'];
        }

        // Generate new token.
        // Prefer cryptographically secure randomness, but keep a fallback
        // so the app doesn't fatal if openssl is unavailable.
        $bytes = '';
        if (function_exists('random_bytes')) {
            try {
                $bytes = random_bytes(16);
            } catch (\Exception $e) {
                $bytes = '';
            }
        }
        if ($bytes === '' && function_exists('openssl_random_pseudo_bytes')) {
            $b = openssl_random_pseudo_bytes(16);
            if (is_string($b)) {
                $bytes = $b;
            }
        }
        if ($bytes === '') {
            // Last resort fallback (not cryptographically strong)
            $bytes = '';
            for ($i = 0; $i < 16; $i++) {
                $bytes .= chr(mt_rand(0, 255));
            }
        }

        $token = bin2hex($bytes);
        $_SESSION['_csrf'] = $token;
        self::setCsrfCookie($token);
        return $token;
    }

    public static function verify($token)
    {
        if (!is_string($token) || $token === '') {
            return false;
        }

        // Validate against session token first.
        $expected = isset($_SESSION['_csrf']) ? $_SESSION['_csrf'] : null;
        if (is_string($expected) && $expected !== '' && hash_equals($expected, $token)) {
            return true;
        }

        // Fallback: validate against cookie token (stateless CSRF).
        $cookie = isset($_COOKIE['_csrf']) ? $_COOKIE['_csrf'] : null;
        if (is_string($cookie) && $cookie !== '' && hash_equals($cookie, $token)) {
            // Re-sync session token if session exists.
            $_SESSION['_csrf'] = $cookie;
            return true;
        }

        return false;
    }
}
