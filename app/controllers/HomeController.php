<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;
use App\Models\ScheduleModel;
use App\Models\ReplacementRequestModel;
use PDO;
use Exception;

final class HomeController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    /** @var array */
    private $config;

    public function __construct($pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    public function index()
    {
        // Jadwal bisa dilihat tanpa login (public)
        $schedules = array();
        $coordinators = array();
        $backupUsers = array();
        $approvedReplacements = array();
        $todaySchedule = null;
        $dbError = null;
        $user = Auth::user();
        $isLoggedIn = Auth::check();
        $isAdmin = Auth::role() === 'admin';
        $isCoordinator = Auth::role() === 'coordinator';
        $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($this->pdo) {
            try {
                $scheduleModel = new ScheduleModel($this->pdo);
                $userModel = new UserModel($this->pdo);
                
                // Tampilkan semua jadwal untuk semua pengunjung
                // Admin dan guest lihat semua, user biasa lihat jadwalnya sendiri
                if (!$isLoggedIn || $isAdmin || $isCoordinator) {
                    // Guest, Admin, atau Koordinator: lihat semua jadwal
                    $schedules = $scheduleModel->all($month);
                } else {
                    // User biasa: lihat jadwal sendiri saja
                    $userId = isset($user['id']) ? (int)$user['id'] : 0;
                    $schedules = $scheduleModel->findByUserId($userId, $month);
                }

                // Get today's schedule (for any user)
                $todaySchedule = $scheduleModel->findByDate(date('Y-m-d'));
                
                // Get coordinators from users table (users with role 'coordinator')
                $coordinators = $userModel->allCoordinators();
                
                // Get backup users (role='backup' OR is_backup_available=1)
                $backupUsers = $userModel->allAvailableBackups();
                
                // Get approved replacements for this month
                try {
                    $replacementModel = new ReplacementRequestModel($this->pdo);
                    $startDate = $month . '-01';
                    $endDate = date('Y-m-t', strtotime($startDate));
                    $approvedReplacements = $replacementModel->getApprovedForDateRange($startDate, $endDate);
                } catch (Exception $e) {
                    // Table might not exist yet, ignore
                    $approvedReplacements = array();
                }
            } catch (Exception $e) {
                $dbError = $e->getMessage();
            }
        } else {
            if (isset($this->config['_db_error']) && (string)$this->config['_db_error'] !== '') {
                $dbError = (string)$this->config['_db_error'];
            } else {
                $dbError = 'Database belum dikonfigurasi.';
            }
        }

        $this->view('home', array(
            'appName' => isset($this->config['app']['name']) ? $this->config['app']['name'] : 'Ronda Almadani',
            'schedules' => $schedules,
            'coordinators' => $coordinators,
            'backupUsers' => $backupUsers,
            'approvedReplacements' => $approvedReplacements,
            'todaySchedule' => $todaySchedule,
            'dbError' => $dbError,
            'user' => $user,
            'isLoggedIn' => $isLoggedIn,
            'isAdmin' => $isAdmin,
            'isCoordinator' => $isCoordinator,
            'month' => $month,
        ));
    }
}
