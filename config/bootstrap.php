<?php

require_once __DIR__ . '/../app/core/Env.php';

\App\Core\Env::load(__DIR__ . '/../.env');

date_default_timezone_set(\App\Core\Env::get('APP_TIMEZONE', 'Asia/Jakarta'));

// ---- Error handling (avoid blank 500s) ----
$debug = strtolower(\App\Core\Env::get('APP_DEBUG', 'false')) === 'true';
if ($debug) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

set_exception_handler(function ($e) use ($debug) {
    $msg = is_object($e) && method_exists($e, 'getMessage') ? $e->getMessage() : 'Unknown error';
    error_log('Uncaught exception: ' . $msg);
    http_response_code(500);
    if ($debug) {
        echo '<h1>500 Server Error</h1><pre>' . htmlspecialchars($msg) . '</pre>';
    } else {
        echo '<h1>500 Server Error</h1><p>Terjadi kesalahan pada server. Silakan coba lagi.</p>';
    }
});

// In production, do NOT convert warnings/notices into exceptions.
// Many environments emit harmless warnings that shouldn't become 500 errors.
if ($debug) {
    set_error_handler(function ($severity, $message, $file, $line) {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    });
}

register_shutdown_function(function () use ($debug) {
    $err = error_get_last();
    if (!$err) {
        return;
    }
    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
    if (!in_array($err['type'], $fatalTypes, true)) {
        return;
    }
    error_log('Fatal error: ' . (isset($err['message']) ? $err['message'] : ''));
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($debug) {
        echo '<h1>500 Server Error</h1><pre>' . htmlspecialchars(print_r($err, true)) . '</pre>';
    } else {
        echo '<h1>500 Server Error</h1><p>Terjadi kesalahan pada server. Silakan coba lagi.</p>';
    }
});

// Load config early (needed if using DB sessions)
$__appConfig = require __DIR__ . '/config.php';

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/DbSessionHandler.php';

// ---- Session hardening / stability ----
$sessionName = \App\Core\Env::get('SESSION_NAME', 'RONDA_SESSION');
$sessionDriver = strtolower(trim(\App\Core\Env::get('SESSION_DRIVER', 'file')));
$sessionTtl = (int)\App\Core\Env::get('SESSION_TTL', '7200'); // Default 2 hours

ini_set('session.use_only_cookies', '1');
// Disable strict mode for better compatibility with Windows/XAMPP
// ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', (string)$sessionTtl);
ini_set('session.cookie_httponly', '1');

// Detect HTTPS behind proxies (Vercel sets x-forwarded-proto=https)
$isHttps = false;
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    $isHttps = true;
}
if (!$isHttps && isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
    $isHttps = true;
}
if ($isHttps) {
    ini_set('session.cookie_secure', '1');
}

// PHP 5.6 doesn't support SameSite natively; use path hack.
$cookiePath = '/';
if (PHP_VERSION_ID < 70300) {
    // Lax is a good default for regular web apps.
    session_set_cookie_params(0, $cookiePath . '; samesite=Lax');
} else {
    // For newer runtimes.
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($sessionName);

    // If configured, store sessions in DB (recommended for Vercel stability).
    if ($sessionDriver === 'db') {
        try {
            if (is_array($__appConfig) && isset($__appConfig['db']) && is_array($__appConfig['db'])) {
                $pdoForSession = \App\Core\Database::pdo($__appConfig['db']);

                // Only enable DB sessions if PDO connection succeeded and the required table exists.
                // If not, fallback to file sessions to avoid fatal 500s.
                $ok = false;
                if ($pdoForSession !== null) {
                    try {
                        $stmt = $pdoForSession->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'sessions' LIMIT 1");
                        $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
                        $ok = $row ? true : false;
                    } catch (\Exception $e2) {
                        $ok = false;
                    }
                }

                if ($ok && $pdoForSession !== null) {
                    $handler = new \App\Core\DbSessionHandler($pdoForSession, $sessionTtl);
                    session_set_save_handler($handler, true);
                } else {
                    if ($pdoForSession === null) {
                        error_log('DB connection failed. Using file sessions.');
                    } else {
                        error_log('DB session table not found. Using file sessions. Please run database/schema.sql to create sessions table.');
                    }
                    $sessionDriver = 'file';
                }
            }
        } catch (\Exception $e) {
            // Fall back to file sessions if DB is not ready.
            error_log('DB session handler init failed: ' . $e->getMessage());
            $sessionDriver = 'file';
        }
    }

    // Safer default for serverless: ensure save path exists.
    if ($sessionDriver !== 'db') {
        // Try XAMPP temp first, then system temp
        $possiblePaths = array(
            'C:\\xampp\\tmp',
            sys_get_temp_dir(),
        );
        foreach ($possiblePaths as $tmp) {
            if (is_string($tmp) && $tmp !== '' && is_dir($tmp) && is_writable($tmp)) {
                ini_set('session.save_path', $tmp);
                break;
            }
        }
    }

    try {
        session_start();
    } catch (\Exception $e) {
        // Last-resort fallback: use built-in file handler.
        error_log('session_start failed, falling back to file sessions: ' . $e->getMessage());
        $tmp = sys_get_temp_dir();
        if (is_string($tmp) && $tmp !== '') {
            ini_set('session.save_path', $tmp);
        }
        if (class_exists('SessionHandler')) {
            @session_set_save_handler(new \SessionHandler(), true);
        }
        @session_start();
    }
}

require_once __DIR__ . '/../app/core/Flash.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Csrf.php';
require_once __DIR__ . '/../app/core/View.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/Controller.php';
