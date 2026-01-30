<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ScheduleRequestModel;
use PDO;

/**
 * Controller for user schedule requests (warga request tanggal ronda)
 */
final class RequestController extends Controller
{
    /** @var PDO */
    private $pdo;

    /** @var array */
    private $config;

    public function __construct($pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    /**
     * List user's requests
     */
    public function index()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        // Admin should go to admin panel
        if (Auth::role() === 'admin') {
            $this->redirect('/admin/requests');
        }

        $user = Auth::user();
        $userId = isset($user['id']) ? (int)$user['id'] : 0;
        $requests = array();

        if ($this->pdo) {
            $model = new ScheduleRequestModel($this->pdo);
            $requests = $model->findByUserId($userId);
        }

        $this->render('requests/index', array(
            'requests' => $requests,
            'csrf' => Csrf::token(),
            'user' => $user
        ));
    }

    /**
     * Show create request form
     */
    public function create()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if (Auth::role() === 'admin') {
            $this->redirect('/admin/requests');
        }

        $this->render('requests/create', array(
            'csrf' => Csrf::token(),
            'user' => Auth::user()
        ));
    }

    /**
     * Store new request
     */
    public function store()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if (Auth::role() === 'admin') {
            $this->redirect('/admin/requests');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/requests');
        }

        $csrfToken = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
        if (!Csrf::verify($csrfToken)) {
            $this->flashError('Token tidak valid, silakan coba lagi.');
            $this->redirect('/requests/create');
        }

        $user = Auth::user();
        $userId = (int)$user['id'];
        $date = isset($_POST['requested_date']) ? trim($_POST['requested_date']) : '';
        $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

        // Validate date format
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $this->flashError('Tanggal tidak valid.');
            $this->redirect('/requests/create');
        }

        // Date must be in next month only
        $nextMonthStart = date('Y-m-01', strtotime('first day of next month'));
        $nextMonthEnd = date('Y-m-t', strtotime('last day of next month'));
        
        if ($date < $nextMonthStart || $date > $nextMonthEnd) {
            $this->flashError('Tanggal harus di bulan depan.');
            $this->redirect('/requests/create');
        }

        if (!$this->pdo) {
            $this->flashError('Database tidak tersedia.');
            $this->redirect('/requests/create');
        }

        try {
            $model = new ScheduleRequestModel($this->pdo);

            // Check if already has request for this date
            if ($model->existsForUserDate($userId, $date)) {
                $this->flashError('Anda sudah memiliki request untuk tanggal ini.');
                $this->redirect('/requests/create');
            }

            if ($model->create($userId, $date, $reason)) {
                $this->flashSuccess('Request jadwal berhasil dikirim. Menunggu persetujuan koordinator.');
                $this->redirect('/requests');
            } else {
                $this->flashError('Gagal mengirim request.');
                $this->redirect('/requests/create');
            }
        } catch (\Exception $e) {
            $this->flashError('Tabel request belum tersedia. Hubungi admin.');
            $this->redirect('/requests');
        }
    }

    /**
     * Cancel pending request
     */
    public function delete()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/requests');
        }

        $csrfToken = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
        if (!Csrf::verify($csrfToken)) {
            $this->flashError('Token tidak valid.');
            $this->redirect('/requests');
        }

        $user = Auth::user();
        $userId = (int)$user['id'];
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($this->pdo && $id > 0) {
            $model = new ScheduleRequestModel($this->pdo);
            if ($model->deleteByUser($id, $userId)) {
                $this->flashSuccess('Request dibatalkan.');
            } else {
                $this->flashError('Gagal membatalkan request.');
            }
        }

        $this->redirect('/requests');
    }
}
