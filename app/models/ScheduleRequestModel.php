<?php

namespace App\Models;

use PDO;

/**
 * Model for schedule requests (user request to be scheduled on specific date)
 */
final class ScheduleRequestModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all requests with user info
     * @param string|null $status Filter by status
     * @return array
     */
    public function all($status = null)
    {
        $sql = '
            SELECT r.*, u.name AS user_name, u.username, u.blok, u.phone,
                   rv.name AS reviewer_name
            FROM schedule_requests r
            LEFT JOIN users u ON r.user_id = u.id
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
     * Get pending requests count
     * @return int
     */
    public function countPending()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM schedule_requests WHERE status = 'pending'");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get approved requests for a specific month
     * @param string $month Format: 'YYYY-MM'
     * @return array
     */
    public function getApprovedForMonth($month)
    {
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        
        $stmt = $this->pdo->prepare("
            SELECT r.user_id, r.requested_date, u.name AS user_name, u.blok
            FROM schedule_requests r
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.status = 'approved'
              AND r.requested_date BETWEEN :start AND :end
            ORDER BY r.requested_date ASC
        ");
        $stmt->execute(array('start' => $startDate, 'end' => $endDate));
        return $stmt->fetchAll();
    }

    /**
     * Get requests by user ID
     * @param int $userId
     * @return array
     */
    public function findByUserId($userId)
    {
        $stmt = $this->pdo->prepare('
            SELECT r.*, rv.name AS reviewer_name
            FROM schedule_requests r
            LEFT JOIN users rv ON r.reviewed_by = rv.id
            WHERE r.user_id = :uid
            ORDER BY r.created_at DESC
        ');
        $stmt->execute(array('uid' => (int)$userId));
        return $stmt->fetchAll();
    }

    /**
     * Find single request by ID
     * @param int $id
     * @return array|null
     */
    public function find($id)
    {
        $stmt = $this->pdo->prepare('
            SELECT r.*, u.name AS user_name, u.username, u.blok
            FROM schedule_requests r
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.id = :id LIMIT 1
        ');
        $stmt->execute(array('id' => (int)$id));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Check if user already has pending/approved request for date
     * @param int $userId
     * @param string $date
     * @return bool
     */
    public function existsForUserDate($userId, $date)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM schedule_requests 
            WHERE user_id = :uid AND requested_date = :d AND status IN ('pending', 'approved')
        ");
        $stmt->execute(array('uid' => (int)$userId, 'd' => $date));
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Create new request
     * @param int $userId
     * @param string $date
     * @param string|null $reason
     * @return bool
     */
    public function create($userId, $date, $reason = null)
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO schedule_requests (user_id, requested_date, reason, status)
            VALUES (:uid, :d, :reason, :status)
        ');
        return $stmt->execute(array(
            'uid' => (int)$userId,
            'd' => $date,
            'reason' => $reason,
            'status' => 'pending'
        ));
    }

    /**
     * Approve a request and create schedule
     * @param int $id Request ID
     * @param int $reviewerId Admin/Koordinator ID
     * @param string|null $note Review note
     * @return bool
     */
    public function approve($id, $reviewerId, $note = null)
    {
        $request = $this->find($id);
        if (!$request) {
            return false;
        }

        // Update request status
        $stmt = $this->pdo->prepare("
            UPDATE schedule_requests 
            SET status = 'approved', reviewed_by = :rv, reviewed_at = NOW(), review_note = :note
            WHERE id = :id
        ");
        $result = $stmt->execute(array(
            'id' => (int)$id,
            'rv' => (int)$reviewerId,
            'note' => $note
        ));

        if ($result) {
            // Create actual schedule
            $scheduleModel = new ScheduleModel($this->pdo);
            $scheduleModel->create($request['user_id'], $request['requested_date']);
        }

        return $result;
    }

    /**
     * Reject a request
     * @param int $id Request ID
     * @param int $reviewerId Admin/Koordinator ID
     * @param string|null $note Rejection reason
     * @return bool
     */
    public function reject($id, $reviewerId, $note = null)
    {
        $stmt = $this->pdo->prepare("
            UPDATE schedule_requests 
            SET status = 'rejected', reviewed_by = :rv, reviewed_at = NOW(), review_note = :note
            WHERE id = :id
        ");
        return $stmt->execute(array(
            'id' => (int)$id,
            'rv' => (int)$reviewerId,
            'note' => $note
        ));
    }

    /**
     * Delete a request (only if pending)
     * @param int $id
     * @param int $userId Owner check
     * @return bool
     */
    public function deleteByUser($id, $userId)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM schedule_requests 
            WHERE id = :id AND user_id = :uid AND status = 'pending'
        ");
        return $stmt->execute(array('id' => (int)$id, 'uid' => (int)$userId));
    }

    /**
     * Get activity log (approved/rejected requests)
     * @param int $limit
     * @return array
     */
    public function getActivityLog($limit = 20)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.id, r.requested_date, r.status, r.review_note, r.reviewed_at,
                   u.name AS user_name, u.username, u.blok,
                   rv.name AS reviewer_name, rv.role AS reviewer_role
            FROM schedule_requests r
            LEFT JOIN users u ON r.user_id = u.id
            LEFT JOIN users rv ON r.reviewed_by = rv.id
            WHERE r.status IN ('approved', 'rejected')
              AND r.reviewed_at IS NOT NULL
            ORDER BY r.reviewed_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get stats for dashboard
     * @return array
     */
    public function getStats()
    {
        $stats = array(
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
            'total' => 0
        );
        
        $stmt = $this->pdo->query("
            SELECT status, COUNT(*) as cnt 
            FROM schedule_requests 
            GROUP BY status
        ");
        $rows = $stmt->fetchAll();
        
        foreach ($rows as $row) {
            $s = $row['status'];
            $c = (int)$row['cnt'];
            if (isset($stats[$s])) {
                $stats[$s] = $c;
            }
            $stats['total'] += $c;
        }
        
        return $stats;
    }
}
