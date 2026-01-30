<?php

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    /** @var PDO|null */
    private static $pdo = null;

    /**
     * @param array<string,mixed> $config
     */
    public static function pdo(array $config)
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        try {
            $host = isset($config['host']) ? (string)$config['host'] : '';
            $port = isset($config['port']) ? (int)$config['port'] : 4000;
            $name = isset($config['name']) ? (string)$config['name'] : '';
            $user = isset($config['user']) ? (string)$config['user'] : '';
            $pass = isset($config['pass']) ? (string)$config['pass'] : '';
            $sslCa = isset($config['ssl_ca_path']) ? (string)$config['ssl_ca_path'] : '';
            $sslCaPem = isset($config['ssl_ca_pem']) ? (string)$config['ssl_ca_pem'] : '';
            $sslRequiredRaw = isset($config['ssl_required']) ? (string)$config['ssl_required'] : '';
            $sslVerifyRaw = isset($config['ssl_verify_server_cert']) ? (string)$config['ssl_verify_server_cert'] : '';

            if ($host === '' || $name === '' || $user === '') {
                // Jangan throw, return null agar homepage tetap tampil
                return null;
            }

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            // ---- TLS / SSL (required by TiDB Cloud Serverless) ----
            // Auto-require SSL when connecting to TiDB Cloud, unless user disables it.
            $autoRequireSsl = ($host !== '' && strpos(strtolower($host), 'tidbcloud.com') !== false);
            $sslRequired = $autoRequireSsl;
            if ($sslRequiredRaw !== '') {
                $v = strtolower(trim($sslRequiredRaw));
                $sslRequired = ($v === '1' || $v === 'true' || $v === 'yes' || $v === 'on');
            }

            // Decide whether to verify server cert.
            $sslVerify = ($sslCa !== '' || $sslCaPem !== '');
            if ($sslVerifyRaw !== '') {
                $v2 = strtolower(trim($sslVerifyRaw));
                $sslVerify = ($v2 === '1' || $v2 === 'true' || $v2 === 'yes' || $v2 === 'on');
            }

            // Jika SSL tidak diharuskan, jangan set opsi SSL apapun (koneksi non-SSL)
            if ($sslRequired) {
                // If CA PEM is provided via env, write it to a temp file and use it.
                if ($sslCa === '' && $sslCaPem !== '') {
                    $tmpDir = sys_get_temp_dir();
                    $tmpFile = rtrim($tmpDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'tidb-ca-' . uniqid('', true) . '.pem';
                    @file_put_contents($tmpFile, $sslCaPem);
                    if (is_file($tmpFile)) {
                        $sslCa = $tmpFile;
                    }
                }

                $sslCaConst = defined('Pdo\Mysql::ATTR_SSL_CA') ? \Pdo\Mysql::ATTR_SSL_CA : (defined('PDO::MYSQL_ATTR_SSL_CA') ? PDO::MYSQL_ATTR_SSL_CA : null);
                if ($sslCa !== '' && $sslCaConst !== null) {
                    $options[$sslCaConst] = $sslCa;
                }

                $sslVerifyConst = defined('Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? \Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT : (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT') ? PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT : null);
                if ($sslVerifyConst !== null) {
                    $options[$sslVerifyConst] = $sslVerify ? true : false;
                }

                $sslKeyConst = defined('Pdo\Mysql::ATTR_SSL_KEY') ? \Pdo\Mysql::ATTR_SSL_KEY : (defined('PDO::MYSQL_ATTR_SSL_KEY') ? PDO::MYSQL_ATTR_SSL_KEY : null);
                if ($sslKeyConst !== null) {
                    $options[$sslKeyConst] = null;
                }
                $sslCertConst = defined('Pdo\Mysql::ATTR_SSL_CERT') ? \Pdo\Mysql::ATTR_SSL_CERT : (defined('PDO::MYSQL_ATTR_SSL_CERT') ? PDO::MYSQL_ATTR_SSL_CERT : null);
                if ($sslCertConst !== null) {
                    $options[$sslCertConst] = null;
                }
            }
            // Jika SSL tidak diharuskan, biarkan $options tetap default (tanpa SSL)

            self::$pdo = new PDO($dsn, $user, $pass, $options);
            return self::$pdo;
        } catch (\Throwable $e) {
            // Jangan throw, return null agar homepage tetap tampil
            if (getenv('APP_DEBUG') === 'true') {
                error_log('DB ERROR: ' . $e->getMessage());
            }
            return null;
        }
    }
}
