<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\ReplacementRequestModel;
use App\Models\ScheduleModel;
use App\Models\UserModel;
use PDO;

/**
 * Controller for coordinator to manage replacement requests
 */
final class CoordinatorReplacementController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * List all replacement requests for coordinator
     */
    public function index()
    {
        Auth::requireRole('coordinator');
        $user = Auth::user();

        $status = isset($_GET['status']) ? trim((string)$_GET['status']) : null;
        $validStatuses = array('pending', 'approved', 'rejected');
        if ($status && !in_array($status, $validStatuses)) {
            $status = null;
        }

        $requests = array();
        $pendingCount = 0;

        if ($this->pdo) {
            try {
                $model = new ReplacementRequestModel($this->pdo);
                $requests = $model->all($status);
                $pendingCount = $model->countPending();
            } catch (\Exception $e) {
                error_log('Coordinator replacement list error: ' . $e->getMessage());
                Flash::set('error', 'Gagal memuat data request pengganti.');
            }
        }

        $this->view('coordinator/replacements', array(
            'requests' => $requests,
            'pendingCount' => $pendingCount,
            'currentStatus' => $status,
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Show approve form with backup selection
     */
    public function approveForm()
    {
        Auth::requireRole('coordinator');

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $request = null;
        $backups = array();

        if ($this->pdo && $id > 0) {
            try {
                $request = (new ReplacementRequestModel($this->pdo))->find($id);
                
                // Get all backup users
                $backups = $this->getBackupUsers();
            } catch (\Exception $e) {
                error_log('Approve form error: ' . $e->getMessage());
            }
        }

        if (!$request) {
            Flash::set('error', 'Request tidak ditemukan.');
            $this->redirect('/coordinator/replacements');
        }

        if ($request['status'] !== 'pending') {
            Flash::set('error', 'Request sudah diproses sebelumnya.');
            $this->redirect('/coordinator/replacements');
        }

        $this->view('coordinator/replacements_approve', array(
            'request' => $request,
            'backups' => $backups,
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Approve request and assign backup
     */
    public function approve()
    {
        Auth::requireRole('coordinator');
        $user = Auth::user();

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/coordinator/replacements');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/coordinator/replacements');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $backupId = isset($_POST['backup_id']) ? (int)$_POST['backup_id'] : 0;
        $note = isset($_POST['note']) ? trim((string)$_POST['note']) : '';

        if ($id <= 0 || $backupId <= 0) {
            Flash::set('error', 'Data tidak lengkap. Pilih backup pengganti.');
            $this->redirect('/coordinator/replacements/approve?id=' . $id);
        }

        try {
            $model = new ReplacementRequestModel($this->pdo);
            $request = $model->find($id);

            if (!$request) {
                Flash::set('error', 'Request tidak ditemukan.');
                $this->redirect('/coordinator/replacements');
            }

            if ($request['status'] !== 'pending') {
                Flash::set('error', 'Request sudah diproses sebelumnya.');
                $this->redirect('/coordinator/replacements');
            }

            // Approve and assign backup
            $model->approve($id, $backupId, $user['id'], $note);
            Flash::set('success', 'Request pengganti berhasil disetujui.');

        } catch (\Exception $e) {
            error_log('Approve replacement error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menyetujui request.');
        }

        $this->redirect('/coordinator/replacements');
    }

    /**
     * Reject request
     */
    public function reject()
    {
        Auth::requireRole('coordinator');
        $user = Auth::user();

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/coordinator/replacements');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/coordinator/replacements');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $note = isset($_POST['note']) ? trim((string)$_POST['note']) : '';

        if ($id <= 0) {
            Flash::set('error', 'Request tidak valid.');
            $this->redirect('/coordinator/replacements');
        }

        try {
            $model = new ReplacementRequestModel($this->pdo);
            $request = $model->find($id);

            if (!$request) {
                Flash::set('error', 'Request tidak ditemukan.');
                $this->redirect('/coordinator/replacements');
            }

            if ($request['status'] !== 'pending') {
                Flash::set('error', 'Request sudah diproses sebelumnya.');
                $this->redirect('/coordinator/replacements');
            }

            $model->reject($id, $user['id'], $note);
            Flash::set('success', 'Request pengganti berhasil ditolak.');

        } catch (\Exception $e) {
            error_log('Reject replacement error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menolak request.');
        }

        $this->redirect('/coordinator/replacements');
    }

    /**
     * Get all available backup users (role=backup OR is_backup_available=1)
     * @return array
     */
    private function getBackupUsers()
    {
        return (new UserModel($this->pdo))->allAvailableBackups();
    }
}
