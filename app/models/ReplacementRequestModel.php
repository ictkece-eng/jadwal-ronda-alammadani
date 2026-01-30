<?php

namespace App\Models;

use PDO;

/**
 * Model for replacement requests (user request backup to replace their schedule)
 */
final class ReplacementRequestModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Create a new replacement request
     * @param int $scheduleId
     * @param string $scheduleDate
     * @param int $requesterId
     * @param string|null $reason
     * @return int
     * @throws \Exception if table doesn't exist
     */
    public function create($scheduleId, $scheduleDate, $requesterId, $reason = null)
    {
        // Check if table exists
        if (!$this->tableExists()) {
            throw new \Exception('Tabel replacement_requests belum dibuat. Jalankan database/add_replacement_requests.sql');
        }
        
        $stmt = $this->pdo->prepare('
            INSERT INTO replacement_requests (schedule_id, schedule_date, requester_id, reason, status)
            VALUES (:sid, :sdate, :rid, :reason, :status)
        ');
        $stmt->execute(array(
            'sid' => (int)$scheduleId,
            'sdate' => $scheduleDate,
            'rid' => (int)$requesterId,
            'reason' => $reason,
            'status' => 'pending',
        ));
        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Find request by ID
     * @param int $id
     * @return array|null
     */
    public function find($id)
    {
        $stmt = $this->pdo->prepare('
            SELECT r.*, 
                   u.name AS requester_name, u.blok AS requester_blok, u.phone AS requester_phone,
                   b.name AS backup_name, b.blok AS backup_blok,
                   rv.name AS reviewer_name
            FROM replacement_requests r
            LEFT JOIN users u ON r.requester_id = u.id
            LEFT JOIN users b ON r.backup_id = b.id
            LEFT JOIN users rv ON r.reviewed_by = rv.id
            WHERE r.id = :id
            LIMIT 1
        ');
        $stmt->execute(array('id' => (int)$id));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Get all requests (for coordinator)
     * @param string|null $status
     * @return array
     */
    public function all($status = null)
    {
        // Check if table exists first
        if (!$this->tableExists()) {
            return array();
        }

        $sql = '
            SELECT r.*, 
                   u.name AS requester_name, u.blok AS requester_blok, u.phone AS requester_phone,
                   b.name AS backup_name, b.blok AS backup_blok,
                   rv.name AS reviewer_name
            FROM replacement_requests r
            LEFT JOIN users u ON r.requester_id = u.id
            LEFT JOIN users b ON r.backup_id = b.id
            LEFT JOIN users rv ON r.reviewed_by = rv.id
        ';
        $params = array();
        
        if ($status) {
            $sql .= ' WHERE r.status = :status';
            $params['status'] = $status;
        }
        
        $sql .= ' ORDER BY r.created_at DESC';
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Check if replacement_requests table exists
     * @return bool
     */
    private function tableExists()
    {
        try {
            $stmt = $this->pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'replacement_requests' LIMIT 1");
            $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
            return $row ? true : false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get pending requests count
     * @return int
     */
    public function countPending()
    {
        if (!$this->tableExists()) {
            return 0;
        }
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM replacement_requests WHERE status = 'pending'");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get requests by requester ID
     * @param int $userId
     * @return array
     */
    public function findByRequesterId($userId)
    {
        if (!$this->tableExists()) {
            return array();
        }
        $stmt = $this->pdo->prepare('
            SELECT r.*, 
                   b.name AS backup_name, b.blok AS backup_blok,
                   rv.name AS reviewer_name
            FROM replacement_requests r
            LEFT JOIN users b ON r.backup_id = b.id
            LEFT JOIN users rv ON r.reviewed_by = rv.id
            WHERE r.requester_id = :uid
            ORDER BY r.created_at DESC
        ');
        $stmt->execute(array('uid' => (int)$userId));
        return $stmt->fetchAll();
    }

    /**
     * Check if user already has pending request for a schedule
     * @param int $scheduleId
     * @param int $requesterId
     * @return bool
     */
    public function hasPendingRequest($scheduleId, $requesterId)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM replacement_requests 
            WHERE schedule_id = :sid AND requester_id = :rid AND status = 'pending'
        ");
        $stmt->execute(array('sid' => (int)$scheduleId, 'rid' => (int)$requesterId));
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Approve request and assign backup
     * @param int $id
     * @param int $backupId
     * @param int $reviewerId
     * @param string|null $note
     */
    public function approve($id, $backupId, $reviewerId, $note = null)
    {
        $stmt = $this->pdo->prepare("
            UPDATE replacement_requests 
            SET status = 'approved', 
                backup_id = :bid, 
                reviewed_by = :rvid, 
                reviewed_at = NOW(),
                review_note = :note
            WHERE id = :id
        ");
        $stmt->execute(array(
            'id' => (int)$id,
            'bid' => (int)$backupId,
            'rvid' => (int)$reviewerId,
            'note' => $note,
        ));
    }

    /**
     * Reject request
     * @param int $id
     * @param int $reviewerId
     * @param string|null $note
     */
    public function reject($id, $reviewerId, $note = null)
    {
        $stmt = $this->pdo->prepare("
            UPDATE replacement_requests 
            SET status = 'rejected', 
                reviewed_by = :rvid, 
                reviewed_at = NOW(),
                review_note = :note
            WHERE id = :id
        ");
        $stmt->execute(array(
            'id' => (int)$id,
            'rvid' => (int)$reviewerId,
            'note' => $note,
        ));
    }

    /**
     * Cancel request (by requester)
     * @param int $id
     * @param int $requesterId
     * @return bool
     */
    public function cancel($id, $requesterId)
    {
        $stmt = $this->pdo->prepare("
            UPDATE replacement_requests 
            SET status = 'cancelled'
            WHERE id = :id AND requester_id = :rid AND status = 'pending'
        ");
        $stmt->execute(array('id' => (int)$id, 'rid' => (int)$requesterId));
        return $stmt->rowCount() > 0;
    }

    /**
     * Get approved replacements for a schedule (to show who's replacing)
     * @param int $scheduleId
     * @return array|null
     */
    public function getApprovedForSchedule($scheduleId)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.*, b.name AS backup_name, b.blok AS backup_blok
            FROM replacement_requests r
            LEFT JOIN users b ON r.backup_id = b.id
            WHERE r.schedule_id = :sid AND r.status = 'approved'
            LIMIT 1
        ");
        $stmt->execute(array('sid' => (int)$scheduleId));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Get all approved replacements for a date range (for schedule display)
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getApprovedForDateRange($startDate, $endDate)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.schedule_id, r.backup_id, b.name AS backup_name, b.blok AS backup_blok
            FROM replacement_requests r
            LEFT JOIN users b ON r.backup_id = b.id
            WHERE r.status = 'approved' AND r.schedule_date BETWEEN :start AND :end
        ");
        $stmt->execute(array('start' => $startDate, 'end' => $endDate));
        $rows = $stmt->fetchAll();
        
        // Index by schedule_id for easy lookup
        $result = array();
        foreach ($rows as $row) {
            $result[$row['schedule_id']] = $row;
        }
        return $result;
    }

    /**
     * Delete a replacement request by ID
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        if (!$this->tableExists()) {
            return false;
        }
        $stmt = $this->pdo->prepare('DELETE FROM replacement_requests WHERE id = :id');
        $stmt->execute(array('id' => (int)$id));
        return $stmt->rowCount() > 0;
    }
}
