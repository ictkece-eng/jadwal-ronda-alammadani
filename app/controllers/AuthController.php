<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Env;
use App\Core\Flash;
use App\Models\UserModel;
use PDO;

final class AuthController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Show unified login page
     */
    public function showLogin()
    {
        // If already logged in, redirect to appropriate page
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'admin') {
                $this->redirect('/admin');
            } elseif ($role === 'coordinator') {
                $this->redirect('/coordinator/replacements');
            } else {
                $this->redirect('/');
            }
            return;
        }
        
        $this->view('auth/login', array(
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Show login page for Warga
     */
    public function showWargaLogin()
    {
        // If already logged in as warga, redirect to home
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'admin') {
                $this->redirect('/admin');
            } elseif ($role === 'coordinator') {
                $this->redirect('/coordinator/replacements');
            } else {
                $this->redirect('/');
            }
            return;
        }
        
        $this->view('auth/login_warga', array(
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Show login page for Coordinator
     */
    public function showCoordinatorLogin()
    {
        // If already logged in as coordinator, redirect to coordinator panel
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'admin') {
                $this->redirect('/admin');
            } elseif ($role === 'coordinator') {
                $this->redirect('/coordinator/replacements');
            } else {
                $this->redirect('/');
            }
            return;
        }
        
        $this->view('auth/login_coordinator', array(
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Show login page for Admin
     */
    public function showAdminPortalLogin()
    {
        // If already logged in as admin, redirect to admin panel
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'admin') {
                $this->redirect('/admin');
            } elseif ($role === 'coordinator') {
                $this->redirect('/coordinator/replacements');
            } else {
                $this->redirect('/');
            }
            return;
        }
        
        $this->view('auth/login_admin_portal', array(
            'csrf' => Csrf::token(),
        ));
    }

    /**
     * Handle unified login (auto-detect role from database)
     */
    public function login()
    {
        $redirectUrl = '/login';
        
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect($redirectUrl);
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect($redirectUrl);
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect($redirectUrl);
        }

        try {
            // Login tanpa cek role dulu (biarkan sistem deteksi dari DB)
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, null);
        } catch (\Exception $e) {
            error_log('Login DB error: ' . $e->getMessage());
            $debug = filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL);

            $dbName = Env::get('DB_NAME', Env::get('DB_DATABASE', ''));
            $dbHost = Env::get('DB_HOST', '');

            $msg = 'Database belum siap. Pastikan tabel sudah dibuat.';

            if ($e instanceof \PDOException) {
                $sqlState = (string)$e->getCode();
                if ($sqlState === '42S02') {
                    $msg = 'Tabel users tidak ditemukan. Jalankan database/setup.sql di TiDB.';
                } elseif ($sqlState === '1045') {
                    $msg = 'Akses database ditolak. Cek DB_USER/DB_PASS.';
                }
            }

            if ($debug) {
                $msg .= ' (' . $e->getMessage() . ')';
            }

            Flash::set('error', $msg);
            $this->redirect($redirectUrl);
        }

        if (!$ok) {
            Flash::set('error', 'Login gagal. Cek username/password.');
            $this->redirect($redirectUrl);
        }

        // Redirect berdasarkan role
        $role = Auth::role();
        if ($role === 'admin') {
            Flash::set('success', 'Selamat datang, Admin!');
            $this->redirect('/admin');
        } elseif ($role === 'coordinator') {
            Flash::set('success', 'Selamat datang, Koordinator!');
            $this->redirect('/coordinator/replacements');
        } else {
            Flash::set('success', 'Berhasil login.');
            $this->redirect('/');
        }
    }

    /**
     * Handle Warga login (only allow warga/backup role)
     */
    public function loginWarga()
    {
        $redirectUrl = '/warga';
        
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect($redirectUrl);
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect($redirectUrl);
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect($redirectUrl);
        }

        try {
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, null);
        } catch (\Exception $e) {
            error_log('Login DB error: ' . $e->getMessage());
            Flash::set('error', 'Database error. Coba lagi nanti.');
            $this->redirect($redirectUrl);
        }

        if (!$ok) {
            Flash::set('error', 'Login gagal. Cek username/password.');
            $this->redirect($redirectUrl);
        }

        // Check if role is warga or backup
        $role = Auth::role();
        if ($role !== 'warga' && $role !== 'backup') {
            Auth::logout();
            Flash::set('error', 'Akun Anda bukan akun Warga. Silakan gunakan portal yang sesuai.');
            $this->redirect($redirectUrl);
        }

        Flash::set('success', 'Selamat datang, Warga!');
        $this->redirect('/');
    }

    /**
     * Handle Coordinator login (only allow coordinator role)
     */
    public function loginCoordinator()
    {
        $redirectUrl = '/coordinator';
        
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect($redirectUrl);
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect($redirectUrl);
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect($redirectUrl);
        }

        try {
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, null);
        } catch (\Exception $e) {
            error_log('Login DB error: ' . $e->getMessage());
            Flash::set('error', 'Database error. Coba lagi nanti.');
            $this->redirect($redirectUrl);
        }

        if (!$ok) {
            Flash::set('error', 'Login gagal. Cek username/password.');
            $this->redirect($redirectUrl);
        }

        // Check if role is coordinator
        $role = Auth::role();
        if ($role !== 'coordinator') {
            Auth::logout();
            Flash::set('error', 'Akun Anda bukan akun Koordinator. Silakan gunakan portal yang sesuai.');
            $this->redirect($redirectUrl);
        }

        Flash::set('success', 'Selamat datang, Koordinator!');
        $this->redirect('/coordinator/replacements');
    }

    /**
     * Handle Admin login (only allow admin role)
     */
    public function loginAdminPortal()
    {
        $redirectUrl = '/coordinator/admin';
        
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect($redirectUrl);
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect($redirectUrl);
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect($redirectUrl);
        }

        try {
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, null);
        } catch (\Exception $e) {
            error_log('Login DB error: ' . $e->getMessage());
            Flash::set('error', 'Database error. Coba lagi nanti.');
            $this->redirect($redirectUrl);
        }

        if (!$ok) {
            Flash::set('error', 'Login gagal. Cek username/password.');
            $this->redirect($redirectUrl);
        }

        // Check if role is admin
        $role = Auth::role();
        if ($role !== 'admin') {
            Auth::logout();
            Flash::set('error', 'Akun Anda bukan akun Admin. Silakan gunakan portal yang sesuai.');
            $this->redirect($redirectUrl);
        }

        Flash::set('success', 'Selamat datang, Administrator!');
        $this->redirect('/admin');
    }

    /**
     * Legacy: redirect old routes to unified login
     */
    public function showUserLogin()
    {
        $this->redirect('/warga');
    }

    public function showAdminLogin()
    {
        $this->redirect('/coordinator/admin');
    }

    public function loginUser()
    {
        $this->loginWarga();
    }

    public function loginAdmin()
    {
        $this->loginAdminPortal();
    }

    public function logout()
    {
        Auth::logout();
        Flash::set('success', 'Logout berhasil.');
        $this->redirect('/');
    }
}
