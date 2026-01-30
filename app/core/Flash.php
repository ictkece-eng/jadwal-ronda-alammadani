<?php

namespace App\Core;

final class Flash
{
    public static function set($key, $message)
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function get($key)
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return null;
        }
        $msg = (string)$_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
}
