<?php

namespace App\Core;

use PDO;
use SessionHandlerInterface;

/**
 * Database-backed PHP session handler.
 *
 * Helps stabilize sessions on serverless platforms (e.g. Vercel) where file sessions
 * may not persist reliably between requests.
 */
final class DbSessionHandler implements SessionHandlerInterface
{
    /** @var PDO */
    private $pdo;

    /** @var int */
    private $ttl;

    /**
     * @param PDO $pdo
     * @param int $ttlSeconds
     */
    public function __construct(PDO $pdo, $ttlSeconds)
    {
        $this->pdo = $pdo;
        $this->ttl = (int)$ttlSeconds;
        if ($this->ttl <= 0) {
            $this->ttl = 1440;
        }
    }

    public function open($savePath, $sessionName): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read($id): string
    {
        $stmt = $this->pdo->prepare('SELECT data FROM sessions WHERE id = :id AND updated_at >= :cutoff LIMIT 1');
        $cutoff = date('Y-m-d H:i:s', time() - $this->ttl);
        $stmt->execute([
            'id' => $id,
            'cutoff' => $cutoff,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || !isset($row['data'])) {
            return '';
        }
        // For BLOB columns, PDO returns string.
        return (string)$row['data'];
    }

    public function write($id, $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO sessions (id, data, updated_at) VALUES (:id, :data, CURRENT_TIMESTAMP) '
            . 'ON DUPLICATE KEY UPDATE data = VALUES(data), updated_at = CURRENT_TIMESTAMP'
        );
        return $stmt->execute([
            'id' => $id,
            'data' => $data,
        ]) ? true : false;
    }

    public function destroy($id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }

    public function gc($maxlifetime): int
    {
        $ttl = (int)$maxlifetime;
        if ($ttl <= 0) {
            $ttl = $this->ttl;
        }
        $cutoff = date('Y-m-d H:i:s', time() - $ttl);
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE updated_at < :cutoff');
        $stmt->execute(['cutoff' => $cutoff]);
        return $stmt->rowCount();
    }
}
