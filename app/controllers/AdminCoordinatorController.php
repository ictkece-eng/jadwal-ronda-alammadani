<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\UserModel;
use PDO;

final class AdminCoordinatorController extends Controller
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

        $items = array();
        $error = null;
        if ($this->pdo) {
            try {
                $userModel = new UserModel($this->pdo);
                $items = $userModel->allCoordinators();
            } catch (\Exception $e) {
                error_log('Admin coordinators index DB error: ' . $e->getMessage());
                $error = 'Database error: ' . $e->getMessage();
                Flash::set('error', 'Database belum siap: ' . $e->getMessage());
                $items = array();
            }
        } else {
            $error = 'Database belum dikonfigurasi.';
        }

        $this->view('admin/coordinators/index', array(
            'items' => $items,
            'error' => $error,
            'csrf' => Csrf::token(),
        ));
    }

    public function createForm()
    {
        Auth::requireRole('admin');
        $this->view('admin/coordinators/create', array(
            'csrf' => Csrf::token(),
        ));
    }

    public function create()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $area = isset($_POST['area']) ? trim((string)$_POST['area']) : '';

        if ($name === '') {
            Flash::set('error', 'Nama wajib diisi.');
            $this->redirect('/admin/coordinators/create');
        }

        try {
            (new CoordinatorModel($this->pdo))->create($name, $phone, $area);
        } catch (\Exception $e) {
            error_log('Admin coordinators create DB error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menambah koordinator. Pastikan tabel database sudah dibuat (schema.sql).');
            $this->redirect('/admin/coordinators');
        }
        Flash::set('success', 'Koordinator berhasil ditambahkan.');
        $this->redirect('/admin/coordinators');
    }

    public function editForm()
    {
        Auth::requireRole('admin');

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        try {
            $item = (new CoordinatorModel($this->pdo))->find($id);
        } catch (\Exception $e) {
            error_log('Admin coordinators editForm DB error: ' . $e->getMessage());
            Flash::set('error', 'Database belum siap. Pastikan sudah menjalankan database/schema.sql dan database/seed.sql.');
            $this->redirect('/admin/coordinators');
        }
        if (!$item) {
            Flash::set('error', 'Data tidak ditemukan.');
            $this->redirect('/admin/coordinators');
        }

        $this->view('admin/coordinators/edit', array(
            'item' => $item,
            'csrf' => Csrf::token(),
        ));
    }

    public function update()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $area = isset($_POST['area']) ? trim((string)$_POST['area']) : '';

        if ($id <= 0 || $name === '') {
            Flash::set('error', 'Input tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        try {
            (new CoordinatorModel($this->pdo))->update($id, $name, $phone, $area);
        } catch (\Exception $e) {
            error_log('Admin coordinators update DB error: ' . $e->getMessage());
            Flash::set('error', 'Gagal mengupdate koordinator. Pastikan tabel database sudah dibuat (schema.sql).');
            $this->redirect('/admin/coordinators');
        }
        Flash::set('success', 'Koordinator berhasil diupdate.');
        $this->redirect('/admin/coordinators');
    }

    public function delete()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            try {
                (new CoordinatorModel($this->pdo))->delete($id);
                Flash::set('success', 'Koordinator berhasil dihapus.');
            } catch (\Exception $e) {
                error_log('Admin coordinators delete DB error: ' . $e->getMessage());
                Flash::set('error', 'Gagal menghapus koordinator. Pastikan tabel database sudah dibuat (schema.sql).');
            }
        }

        $this->redirect('/admin/coordinators');
    }
}
