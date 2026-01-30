<?php

// Vercel entrypoint. This file is used by serverless routing.

require_once __DIR__ . '/../config/bootstrap.php';

$config = require __DIR__ . '/../config/config.php';

// On Vercel, BASE_URL is always empty (root level deployment)
// The /api/index.php serverless function handles all routes from '/'
define('BASE_URL', '');
$baseUrl = BASE_URL;

require_once __DIR__ . '/../app/models/UserModel.php';
require_once __DIR__ . '/../app/models/ScheduleModel.php';
require_once __DIR__ . '/../app/models/CoordinatorModel.php';
require_once __DIR__ . '/../app/models/ScheduleRequestModel.php';
require_once __DIR__ . '/../app/models/ReplacementRequestModel.php';

require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AdminScheduleController.php';
require_once __DIR__ . '/../app/controllers/AdminCoordinatorController.php';
require_once __DIR__ . '/../app/controllers/AdminUserController.php';
require_once __DIR__ . '/../app/controllers/AdminRequestController.php';
require_once __DIR__ . '/../app/controllers/AdminReplacementController.php';
require_once __DIR__ . '/../app/controllers/RequestController.php';
require_once __DIR__ . '/../app/controllers/ReplacementController.php';
require_once __DIR__ . '/../app/controllers/CoordinatorReplacementController.php';

use App\Core\Database;
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AdminScheduleController;
use App\Controllers\AdminCoordinatorController;
use App\Controllers\AdminUserController;
use App\Controllers\AdminRequestController;
use App\Controllers\RequestController;
use App\Controllers\ReplacementController;
use App\Controllers\CoordinatorReplacementController;

$pdo = null;
$pdoError = '';
try {
    $pdo = Database::pdo($config['db']);
    if ($pdo === null) {
        // Database::pdo returns null on failure, check config for details
        $host = isset($config['db']['host']) ? $config['db']['host'] : '';
        $name = isset($config['db']['name']) ? $config['db']['name'] : '';
        $user = isset($config['db']['user']) ? $config['db']['user'] : '';
        
        if ($host === '' || $name === '' || $user === '') {
            $pdoError = 'Database belum dikonfigurasi. Pastikan environment variables DATABASE_URL atau DB_HOST, DB_NAME, DB_USER sudah di-set di Vercel.';
        } else {
            $pdoError = 'Koneksi database gagal. Periksa kredensial database dan pastikan DB_SSL_CA_PEM sudah di-set dengan benar di Vercel environment variables.';
        }
    }
} catch (Exception $e) {
    $pdo = null;
    $pdoError = $e->getMessage();
}

if ($pdoError !== '') {
    $config['_db_error'] = $pdoError;
}

$router = new Router();

$home = new HomeController($pdo, $config);
$auth = new AuthController($pdo);
$admin = new AdminController();
$adminSchedules = new AdminScheduleController($pdo);
$adminCoordinators = new AdminCoordinatorController($pdo);
$adminUsers = new AdminUserController($pdo);
$adminRequests = new AdminRequestController($pdo, $config);
$requests = new RequestController($pdo, $config);
$replacements = new ReplacementController($pdo);
$coordReplacements = new CoordinatorReplacementController($pdo);

$router->get('/', function () use ($home) { $home->index(); });

// Unified login (single page for both admin & almadani)
$router->get('/login', function () use ($auth) { $auth->showLogin(); });
$router->post('/login', function () use ($auth) { $auth->login(); });

// Portal Warga login
$router->get('/warga', function () use ($auth) { $auth->showWargaLogin(); });
$router->post('/warga/login', function () use ($auth) { $auth->loginWarga(); });

// Portal Koordinator login
$router->get('/coordinator', function () use ($auth) { $auth->showCoordinatorLogin(); });
$router->post('/coordinator/login', function () use ($auth) { $auth->loginCoordinator(); });

// Portal Admin login
$router->get('/coordinator/admin', function () use ($auth) { $auth->showAdminPortalLogin(); });
$router->post('/coordinator/admin/login', function () use ($auth) { $auth->loginAdminPortal(); });

// Legacy routes -> redirect to unified login
$router->get('/admin/login', function () use ($auth) { $auth->showLogin(); });
$router->post('/admin/login', function () use ($auth) { $auth->login(); });

$router->get('/admin', function () use ($admin) { $admin->dashboard(); });

// Admin Users CRUD
$router->get('/admin/users', function () use ($adminUsers) { $adminUsers->index(); });
$router->get('/admin/users/create', function () use ($adminUsers) { $adminUsers->createForm(); });
$router->post('/admin/users/create', function () use ($adminUsers) { $adminUsers->create(); });
$router->get('/admin/users/edit', function () use ($adminUsers) { $adminUsers->editForm(); });
$router->post('/admin/users/edit', function () use ($adminUsers) { $adminUsers->update(); });
$router->post('/admin/users/delete', function () use ($adminUsers) { $adminUsers->delete(); });

// Admin Schedules (simplified - generate based)
$router->get('/admin/schedules', function () use ($adminSchedules) { $adminSchedules->index(); });
$router->post('/admin/schedules/generate', function () use ($adminSchedules) { $adminSchedules->generate(); });
$router->post('/admin/schedules/delete', function () use ($adminSchedules) { $adminSchedules->delete(); });
$router->post('/admin/schedules/clear', function () use ($adminSchedules) { $adminSchedules->clear(); });

$router->get('/admin/coordinators', function () use ($adminCoordinators) { $adminCoordinators->index(); });
$router->get('/admin/coordinators/create', function () use ($adminCoordinators) { $adminCoordinators->createForm(); });
$router->post('/admin/coordinators/create', function () use ($adminCoordinators) { $adminCoordinators->create(); });
$router->get('/admin/coordinators/edit', function () use ($adminCoordinators) { $adminCoordinators->editForm(); });
$router->post('/admin/coordinators/edit', function () use ($adminCoordinators) { $adminCoordinators->update(); });
$router->post('/admin/coordinators/delete', function () use ($adminCoordinators) { $adminCoordinators->delete(); });

// Admin Requests (approve/reject user schedule requests)
$router->get('/admin/requests', function () use ($adminRequests) { $adminRequests->index(); });
$router->post('/admin/requests/approve', function () use ($adminRequests) { $adminRequests->approve(); });
$router->post('/admin/requests/reject', function () use ($adminRequests) { $adminRequests->reject(); });

// Coordinator Requests (same controller, different view)
$router->get('/coordinator/requests', function () use ($adminRequests) { $adminRequests->index(); });
$router->post('/coordinator/requests/approve', function () use ($adminRequests) { $adminRequests->approve(); });
$router->post('/coordinator/requests/reject', function () use ($adminRequests) { $adminRequests->reject(); });

// User Requests (warga request jadwal)
$router->get('/requests', function () use ($requests) { $requests->index(); });
$router->get('/requests/create', function () use ($requests) { $requests->create(); });
$router->post('/requests/store', function () use ($requests) { $requests->store(); });
$router->post('/requests/delete', function () use ($auth, $requests) {
    if (\App\Core\Auth::role() === 'admin') {
        $requests->delete();
    } else {
        http_response_code(403); echo 'Forbidden';
    }
});

// User replacement request routes (minta pengganti)
$router->get('/replacements', function () use ($replacements) { $replacements->index(); });
$router->get('/replacements/create', function () use ($replacements) { $replacements->createForm(); });
$router->post('/replacements/create', function () use ($replacements) { $replacements->create(); });

$router->post('/replacements/cancel', function () use ($replacements) { $replacements->cancel(); });

// Admin replacements management
$adminReplacements = new \App\Controllers\AdminReplacementController($pdo);
$router->get('/admin/replacements', function () use ($adminReplacements) { $adminReplacements->index(); });
$router->post('/admin/replacements/delete', function () use ($adminReplacements) { $adminReplacements->delete(); });

// Coordinator replacement management routes
$router->get('/coordinator/replacements', function () use ($coordReplacements) { $coordReplacements->index(); });
$router->get('/coordinator/replacements/approve', function () use ($coordReplacements) { $coordReplacements->approveForm(); });
$router->post('/coordinator/replacements/approve', function () use ($coordReplacements) { $coordReplacements->approve(); });
$router->post('/coordinator/replacements/reject', function () use ($coordReplacements) { $coordReplacements->reject(); });

$router->get('/logout', function () use ($auth) { $auth->logout(); });

// Health check endpoint (useful on Vercel)
$router->get('/health', function () use ($pdo, $config) {
    header('Content-Type: application/json; charset=utf-8');

    $debug = isset($config['app']['debug']) ? (bool)$config['app']['debug'] : false;
    $res = [
        'ok' => true,
        'app' => isset($config['app']['name']) ? (string)$config['app']['name'] : 'app',
        'env' => isset($config['app']['env']) ? (string)$config['app']['env'] : 'unknown',
        'session' => [
            'active' => (session_status() === PHP_SESSION_ACTIVE),
            'name' => session_name(),
        ],
        'db' => [
            'connected' => ($pdo ? true : false),
        ],
        'time' => date('c'),
    ];

    // If DB connected, verify required tables exist in the selected database.
    if ($pdo) {
        try {
            $required = ['users', 'schedules', 'coordinators', 'sessions'];
            $missing = [];
            foreach ($required as $t) {
                $stmt = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '" . addslashes($t) . "' LIMIT 1");
                $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
                if (!$row) {
                    $missing[] = $t;
                }
            }
            if (count($missing) > 0) {
                $res['ok'] = false;
                $res['db']['missing_tables'] = $missing;
            }
        } catch (\Exception $e) {
            $res['ok'] = false;
            $res['db']['table_check_error'] = 'failed';
            if ($debug) {
                $res['db']['table_check_error_detail'] = $e->getMessage();
            }
        }
    }

    if ($debug && isset($config['_db_error']) && (string)$config['_db_error'] !== '') {
        $res['db']['error'] = (string)$config['_db_error'];
    }

    echo json_encode($res);
});

$method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$uriPath = parse_url($requestUri, PHP_URL_PATH);
if (!$uriPath) {
    $uriPath = '/';
}

// When deployed with Vercel rewrite, uriPath comes as real path from root.
$router->dispatch($method, $uriPath, $baseUrl);
