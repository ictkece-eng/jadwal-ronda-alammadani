<?php

$dbUrl = \App\Core\Env::get('DATABASE_URL', '');

$dbHost = \App\Core\Env::get('DB_HOST', '');
$dbPort = (int)\App\Core\Env::get('DB_PORT', '4000');
$dbName = \App\Core\Env::get('DB_NAME', 'ronda');
$dbUser = \App\Core\Env::get('DB_USER', '');
if ($dbUser === '') {
    $dbUser = \App\Core\Env::get('DB_USERNAME', '');
}
if ($dbUser === '') {
    $dbUser = \App\Core\Env::get('DB_USER_NAME', '');
}

$dbPass = \App\Core\Env::get('DB_PASS', '');
if ($dbPass === '') {
    $dbPass = \App\Core\Env::get('DB_PASSWORD', '');
}

if ($dbName === '' || $dbName === 'ronda') {
    $altName = \App\Core\Env::get('DB_DATABASE', '');
    if ($altName !== '') {
        $dbName = $altName;
    }
}

if ($dbUrl !== '') {
    $p = parse_url($dbUrl);
    if (is_array($p)) {
        if (isset($p['host'])) {
            $dbHost = (string)$p['host'];
        }
        if (isset($p['port'])) {
            $dbPort = (int)$p['port'];
        }
        if (isset($p['path'])) {
            $dbName = ltrim((string)$p['path'], '/');
        }
        if (isset($p['user'])) {
            $dbUser = (string)$p['user'];
        }
        if (isset($p['pass'])) {
            $dbPass = (string)$p['pass'];
        }
    }
}

// Normalize host (underscores/spaces are invalid in DNS hostnames and can cause getaddrinfo failures)
if ($dbHost !== '') {
    $dbHost = trim($dbHost);
    $dbHost = str_replace(' ', '', $dbHost);
    $dbHost = str_replace('_', '-', $dbHost);
    $dbHost = preg_replace('/-+/', '-', $dbHost);
    if ($dbHost === null) {
        // preg_replace can return null on error; fallback to non-regex normalization
        $dbHost = str_replace('__', '-', str_replace('--', '-', $dbHost));
    }
}

error_log('DEBUG_ENV DB_HOST=' . getenv('DB_HOST'));
error_log('DEBUG_ENV DB_NAME=' . getenv('DB_NAME'));
error_log('DEBUG_ENV DB_USER=' . getenv('DB_USER'));
error_log('DEBUG_ENV DB_PASS=' . (getenv('DB_PASS') ? '***' : ''));
error_log('DEBUG_ENV DB_SSL_CA_PATH=' . getenv('DB_SSL_CA_PATH'));

return [
    'app' => [
        'name' => \App\Core\Env::get('APP_NAME', 'Ronda Almadani'),
        'env' => \App\Core\Env::get('APP_ENV', 'local'),
        'debug' => strtolower(\App\Core\Env::get('APP_DEBUG', 'false')) === 'true',
        'timezone' => \App\Core\Env::get('APP_TIMEZONE', 'Asia/Jakarta'),
    ],
    'db' => [
        'host' => $dbHost,
        'port' => $dbPort,
        'name' => $dbName,
        'user' => $dbUser,
        'pass' => $dbPass,
        'ssl_ca_path' => \App\Core\Env::get('DB_SSL_CA_PATH', ''),
        // Optional: provide CA certificate via env (useful for serverless deploys like Vercel)
        'ssl_ca_pem' => \App\Core\Env::get('DB_SSL_CA_PEM', ''),
        // Optional flags (strings like "true"/"false").
        // If omitted, the app will auto-require SSL for TiDB Cloud hosts.
        'ssl_required' => \App\Core\Env::get('DB_SSL_REQUIRED', ''),
        'ssl_verify_server_cert' => \App\Core\Env::get('DB_SSL_VERIFY_SERVER_CERT', ''),
    ],
];
