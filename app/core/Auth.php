<?php

namespace App\Core;

use App\Models\UserModel;

final class Auth
{
    public static function user()
    {
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function check()
    {
        return self::user() !== null;
    }

    public static function role()
    {
        $u = self::user();
        return is_array($u) && isset($u['role']) ? $u['role'] : null;
    }

    public static function attemptLogin(UserModel $users, $username, $password, $requiredRole = null)
    {
        $user = $users->findByUsername($username);
        if (!$user) {
            return false;
        }

        if ($requiredRole !== null && (!isset($user['role']) || $user['role'] !== $requiredRole)) {
            return false;
        }

        $hash = isset($user['password_hash']) ? (string)$user['password_hash'] : '';
        if ($hash === '' || !password_verify($password, $hash)) {
            return false;
        }

        // Store minimal user info in session
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'username' => (string)$user['username'],
            'role' => (string)$user['role'],
            'name' => isset($user['name']) ? (string)$user['name'] : '',
        ];

        return true;
    }

    public static function logout()
    {
        unset($_SESSION['user']);
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            http_response_code(302);
            $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
            header('Location: ' . $base . '/login');
            exit;
        }
    }

    public static function requireRole($role)
    {
        if (!self::check() || self::role() !== $role) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            http_response_code(302);
            $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
            header('Location: ' . $base . '/login');
            exit;
        }
    }
}
