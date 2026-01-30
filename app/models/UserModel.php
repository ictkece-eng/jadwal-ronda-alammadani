<?php

namespace App\Models;

use PDO;

final class UserModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare('SELECT id, username, name, blok, phone, role, password_hash FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(array('u' => $username));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, username, name, blok, phone, role, password_hash, is_backup_available FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(array('id' => (int)$id));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Get all users (for admin)
     * @return array
     */
    public function all()
    {
        $stmt = $this->pdo->query('SELECT id, username, name, blok, phone, role, created_at FROM users ORDER BY blok ASC, name ASC');
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    /**
     * Get paginated users (for admin)
     * @param int $page
     * @param int $perPage
     * @param string|null $search
     * @return array
     */
    public function paginate($page = 1, $perPage = 10, $search = null)
    {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE role != 'admin'";
        $params = array();
        
        if ($search !== null && $search !== '') {
            $whereClause .= " AND (name LIKE :search OR blok LIKE :search2 OR phone LIKE :search3 OR username LIKE :search4)";
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
            $params['search3'] = '%' . $search . '%';
            $params['search4'] = '%' . $search . '%';
        }
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM users " . $whereClause;
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        
        // Get paginated data
        $sql = "SELECT id, username, name, blok, phone, role, is_backup_available, created_at FROM users " . $whereClause . " ORDER BY blok ASC, name ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val, \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        
        return array(
            'data' => $rows ? $rows : array(),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => (int)ceil($total / $perPage),
        );
    }

    /**
     * Get non-admin users (for schedule assignment dropdown)
     * @return array
     */
    public function allNonAdmin()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, blok, phone, role FROM users WHERE role != 'admin' ORDER BY blok ASC, name ASC");
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    public function create($username, $name, $blok, $phone, $role, $password, $isBackupAvailable = false)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare('INSERT INTO users (username, name, blok, phone, role, password_hash, is_backup_available) VALUES (:u, :n, :b, :p, :r, :h, :ba)');
        $stmt->execute(array(
            'u' => (string)$username,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
            'r' => (string)$role,
            'h' => $hash,
            'ba' => $isBackupAvailable ? 1 : 0,
        ));
        return $this->pdo->lastInsertId();
    }

    public function update($id, $username, $name, $blok, $phone, $role, $password = null)
    {
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, blok = :b, phone = :p, role = :r, password_hash = :h WHERE id = :id');
            $stmt->execute(array(
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'b' => $blok ? (string)$blok : null,
                'p' => $phone ? (string)$phone : null,
                'r' => (string)$role,
                'h' => $hash,
            ));
        } else {
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, blok = :b, phone = :p, role = :r WHERE id = :id');
            $stmt->execute(array(
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'b' => $blok ? (string)$blok : null,
                'p' => $phone ? (string)$phone : null,
                'r' => (string)$role,
            ));
        }
    }

    /**
     * Simple update - only name, blok, phone
     */
    public function updateSimple($id, $name, $blok, $phone)
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :n, blok = :b, phone = :p WHERE id = :id');
        $stmt->execute(array(
            'id' => (int)$id,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
        ));
    }

    /**
     * Update with role - name, blok, phone, role, and is_backup_available
     */
    public function updateWithRole($id, $name, $blok, $phone, $role, $isBackupAvailable = false)
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :n, blok = :b, phone = :p, role = :r, is_backup_available = :ba WHERE id = :id');
        $stmt->execute(array(
            'id' => (int)$id,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
            'r' => (string)$role,
            'ba' => $isBackupAvailable ? 1 : 0,
        ));
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(array('id' => (int)$id));
    }

    /**
     * Get all coordinators (users with role 'coordinator')
     * @return array
     */
    public function allCoordinators()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, blok, phone, role FROM users WHERE role = 'coordinator' ORDER BY name ASC");
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    /**
     * Get all available backups (role='backup' OR is_backup_available=1)
     * @return array
     */
    public function allAvailableBackups()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, blok, phone, role, is_backup_available FROM users WHERE role = 'backup' OR is_backup_available = 1 ORDER BY name ASC");
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    public function usernameExists($username, $excludeId = null)
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u AND id != :id');
            $stmt->execute(array('u' => $username, 'id' => (int)$excludeId));
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u');
            $stmt->execute(array('u' => $username));
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}
