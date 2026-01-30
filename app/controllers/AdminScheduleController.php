<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\ScheduleModel;
use App\Models\ScheduleRequestModel;
use App\Models\UserModel;
use PDO;

final class AdminScheduleController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        Auth::requireRole('admin');

        // Get month from query param or default to current
        $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
        
        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $items = array();
        $users = array();
        $approvedCount = 0;
        if ($this->pdo) {
            try {
                $items = (new ScheduleModel($this->pdo))->all($month);
                $users = (new UserModel($this->pdo))->allNonAdmin();
                $approvedCount = count((new ScheduleRequestModel($this->pdo))->getApprovedForMonth($month));
            } catch (\Exception $e) {
                error_log('Admin schedules index DB error: ' . $e->getMessage());
                Flash::set('error', 'Database belum siap.');
                $items = array();
            }
        }

        $this->view('admin/schedules/index', array(
            'items' => $items,
            'users' => $users,
            'month' => $month,
            'approvedCount' => $approvedCount,
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Generate schedules for a month
     */
    public function generate()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');
        
        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            Flash::set('error', 'Format bulan tidak valid.');
            $this->redirect('/admin/schedules');
        }

        try {
            $userModel = new UserModel($this->pdo);
            $scheduleModel = new ScheduleModel($this->pdo);
            $requestModel = new ScheduleRequestModel($this->pdo);

            // Get all non-admin users (with blok info for scheduling)
            $users = $userModel->allNonAdmin();
            
            if (empty($users)) {
                Flash::set('error', 'Tidak ada warga (user) untuk dijadwalkan. Tambahkan user dulu.');
                $this->redirect('/admin/schedules?month=' . $month);
            }

            // Get approved requests for this month (these will be preserved)
            $approvedRequests = $requestModel->getApprovedForMonth($month);
            $approvedCount = count($approvedRequests);

            // Pass full user data (including blok) for smart scheduling, plus approved requests
            $created = $scheduleModel->generateForMonth($month, $users, $approvedRequests);
            
            $message = 'Berhasil generate ' . $created . ' jadwal untuk bulan ' . $month;
            if ($approvedCount > 0) {
                $message .= ' (+ ' . $approvedCount . ' jadwal dari request yang disetujui tetap dipertahankan)';
            }
            
            Flash::set('success', $message);
        } catch (\Exception $e) {
            error_log('Generate schedules error: ' . $e->getMessage());
            Flash::set('error', 'Gagal generate jadwal: ' . $e->getMessage());
        }

        $this->redirect('/admin/schedules?month=' . $month);
    }

    public function delete()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');

        if ($id > 0) {
            try {
                (new ScheduleModel($this->pdo))->delete($id);
                Flash::set('success', 'Jadwal berhasil dihapus.');
            } catch (\Exception $e) {
                error_log('Admin schedules delete DB error: ' . $e->getMessage());
                Flash::set('error', 'Gagal menghapus jadwal.');
            }
        }

        $this->redirect('/admin/schedules?month=' . $month);
    }

    /**
     * Clear all schedules for a month
     */
    public function clear()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $month = isset($_POST['month']) ? $_POST['month'] : date('Y-m');

        try {
            (new ScheduleModel($this->pdo))->deleteByMonth($month);
            Flash::set('success', 'Semua jadwal bulan ' . $month . ' berhasil dihapus.');
        } catch (\Exception $e) {
            error_log('Clear schedules error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menghapus jadwal.');
        }

        $this->redirect('/admin/schedules?month=' . $month);
    }
}
