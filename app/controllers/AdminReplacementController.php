<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ReplacementRequestModel;
use PDO;

final class AdminReplacementController extends Controller
{
    /** @var PDO */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        Auth::requireRole('admin');
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $requests = array();
        $pendingCount = 0;
        if ($this->pdo) {
            $model = new ReplacementRequestModel($this->pdo);
            $requests = $model->all($status);
            $pendingCount = $model->countPending();
        }
        $this->view('admin/replacements/index', array(
            'requests' => $requests,
            'pendingCount' => $pendingCount,
            'currentStatus' => $status,
            'csrf' => Csrf::token()
        ));
    }

    public function delete()
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/replacements');
        }
        $csrfToken = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
        if (!Csrf::verify($csrfToken)) {
            $this->flashError('Token tidak valid.');
            $this->redirect('/admin/replacements');
        }
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($this->pdo && $id > 0) {
            $model = new ReplacementRequestModel($this->pdo);
            if ($model->delete($id)) {
                $this->flashSuccess('Request pengganti berhasil dihapus.');
            } else {
                $this->flashError('Gagal menghapus request pengganti.');
            }
        }
        $this->redirect('/admin/replacements');
    }
}
