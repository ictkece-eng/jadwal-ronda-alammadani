<?php

namespace App\Core;

final class Env
{
    /** @var array<string,string> */
    private static $vars = array();

    public static function load($filePath)
    {
        if (!is_file($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || self::startsWith($line, '#')) {
                continue;
            }

            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));

            // Remove surrounding quotes
            if ((self::startsWith($val, '"') && self::endsWith($val, '"')) || (self::startsWith($val, "'") && self::endsWith($val, "'"))) {
                $val = substr($val, 1, -1);
            }

            self::$vars[$key] = $val;
            $_ENV[$key] = $val;
        }
    }

    public static function get($key, $default = null)
    {
        if (array_key_exists($key, self::$vars)) {
            return self::$vars[$key];
        }
        $g = getenv($key);
        if ($g !== false) {
            return (string)$g;
        }
        if (isset($_ENV[$key])) {
            return (string)$_ENV[$key];
        }
        if (isset($_SERVER[$key])) {
            return (string)$_SERVER[$key];
        }
        return $default !== null ? (string)$default : '';
    }

    private static function startsWith($haystack, $needle)
    {
        return $needle === '' || substr($haystack, 0, strlen($needle)) === $needle;
    }

    private static function endsWith($haystack, $needle)
    {
        return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
    }
}
