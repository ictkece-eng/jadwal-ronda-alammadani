<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/bootstrap.php';

$config = require __DIR__ . '/../config/config.php';

// Base URL for subfolder installs (e.g. /ronda%20almadani/Ronda-Almadani/public)
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$baseUrl = rtrim(dirname($scriptName), '/');
if ($baseUrl === '\\' || $baseUrl === '.') {
    $baseUrl = '';
}

define('BASE_URL', $baseUrl);

// Manual includes (simple app, no composer autoload)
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
} catch (Exception $e) {
    // Keep app usable without DB (home will show warning)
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

// Admin/Coordinator request management routes
$router->get('/admin/requests', function () use ($adminRequests) { $adminRequests->index(); });
$router->post('/admin/requests/approve', function () use ($adminRequests) { $adminRequests->approve(); });
$router->post('/admin/requests/reject', function () use ($adminRequests) { $adminRequests->reject(); });

// Coordinator request routes (same as admin)
$router->get('/coordinator/requests', function () use ($adminRequests) { $adminRequests->index(); });
$router->post('/coordinator/requests/approve', function () use ($adminRequests) { $adminRequests->approve(); });
$router->post('/coordinator/requests/reject', function () use ($adminRequests) { $adminRequests->reject(); });

// User schedule request routes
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

// Health check endpoint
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

$router->dispatch($method, $uriPath, $baseUrl);
