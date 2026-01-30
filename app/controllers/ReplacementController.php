<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\ReplacementRequestModel;
use App\Models\ScheduleModel;
use PDO;

/**
 * Controller for user replacement requests (warga minta pengganti)
 */
final class ReplacementController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Show user's replacement requests history and schedules
     */
    public function index()
    {
        Auth::requireLogin();
        $user = Auth::user();

        $requests = array();
        $schedules = array();
        $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
        
        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($this->pdo) {
            try {
                $requests = (new ReplacementRequestModel($this->pdo))->findByRequesterId($user['id']);
                $schedules = (new ScheduleModel($this->pdo))->findByUserId($user['id'], $month);
            } catch (\Exception $e) {
                error_log('Replacement requests error: ' . $e->getMessage());
            }
        }

        $this->view('replacements/index', array(
            'requests' => $requests,
            'schedules' => $schedules,
            'month' => $month,
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Show form to request replacement
     */
    public function createForm()
    {
        Auth::requireLogin();
        $user = Auth::user();

        $scheduleId = isset($_GET['schedule_id']) ? (int)$_GET['schedule_id'] : 0;
        $schedule = null;

        if ($this->pdo && $scheduleId > 0) {
            try {
                $schedule = (new ScheduleModel($this->pdo))->find($scheduleId);
                
                // Verify this schedule belongs to the user
                if ($schedule && (int)$schedule['user_id'] !== (int)$user['id']) {
                    Flash::set('error', 'Anda tidak memiliki akses ke jadwal ini.');
                    $this->redirect('/');
                }
            } catch (\Exception $e) {
                error_log('Get schedule error: ' . $e->getMessage());
            }
        }

        if (!$schedule) {
            Flash::set('error', 'Jadwal tidak ditemukan.');
            $this->redirect('/');
        }

        $this->view('replacements/create', array(
            'schedule' => $schedule,
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Submit replacement request
     */
    public function create()
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/');
        }

        $scheduleId = isset($_POST['schedule_id']) ? (int)$_POST['schedule_id'] : 0;
        $reason = isset($_POST['reason']) ? trim((string)$_POST['reason']) : '';

        if ($scheduleId <= 0) {
            Flash::set('error', 'Jadwal tidak valid.');
            $this->redirect('/');
        }

        try {
            $scheduleModel = new ScheduleModel($this->pdo);
            $schedule = $scheduleModel->find($scheduleId);

            if (!$schedule) {
                Flash::set('error', 'Jadwal tidak ditemukan.');
                $this->redirect('/');
            }

            // Verify ownership
            if ((int)$schedule['user_id'] !== (int)$user['id']) {
                Flash::set('error', 'Anda tidak memiliki akses ke jadwal ini.');
                $this->redirect('/');
            }

            $replacementModel = new ReplacementRequestModel($this->pdo);

            // Check if already has pending request
            if ($replacementModel->hasPendingRequest($scheduleId, $user['id'])) {
                Flash::set('error', 'Anda sudah memiliki request pengganti untuk jadwal ini.');
                $this->redirect('/replacements');
            }

            // Create request
            $replacementModel->create($scheduleId, $schedule['schedule_date'], $user['id'], $reason);
            Flash::set('success', 'Request pengganti berhasil dikirim. Tunggu persetujuan koordinator.');

        } catch (\Exception $e) {
            error_log('Create replacement request error: ' . $e->getMessage());
            $errorMsg = $e->getMessage();
            
            // Check if it's a table not exists error
            if (strpos($errorMsg, 'replacement_requests') !== false || strpos($errorMsg, 'belum dibuat') !== false) {
                Flash::set('error', 'Fitur pengganti belum siap. Tabel database belum dibuat.');
            } else {
                Flash::set('error', 'Gagal mengirim request pengganti. Silakan coba lagi.');
            }
        }

        $this->redirect('/replacements');
    }

    /**
     * Cancel a pending request
     */
    public function cancel()
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/replacements');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/replacements');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($id <= 0) {
            Flash::set('error', 'Request tidak valid.');
            $this->redirect('/replacements');
        }

        try {
            $model = new ReplacementRequestModel($this->pdo);
            $success = $model->cancel($id, $user['id']);
            
            if ($success) {
                Flash::set('success', 'Request pengganti berhasil dibatalkan.');
            } else {
                Flash::set('error', 'Gagal membatalkan request. Mungkin sudah diproses.');
            }
        } catch (\Exception $e) {
            error_log('Cancel replacement request error: ' . $e->getMessage());
            Flash::set('error', 'Gagal membatalkan request.');
        }

        $this->redirect('/replacements');
    }
}
