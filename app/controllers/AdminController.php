<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ScheduleRequestModel;
use App\Models\UserModel;

final class AdminController extends Controller
{
    public function dashboard()
    {
        Auth::requireRole('admin');
        
        $activityLog = array();
        $stats = array('pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0);
        $userCount = 0;
        $coordinatorCount = 0;
        
        // Get database connection
        $config = require __DIR__ . '/../../config/config.php';
        try {
            $pdo = Database::pdo($config['db']);
            
            $requestModel = new ScheduleRequestModel($pdo);
            $activityLog = $requestModel->getActivityLog(15);
            $stats = $requestModel->getStats();
            
            $userModel = new UserModel($pdo);
            $userCount = count($userModel->all());
            $coordinatorCount = count($userModel->allCoordinators());
        } catch (\Exception $e) {
            // Silent fail, dashboard still works
            error_log('Admin dashboard error: ' . $e->getMessage());
        }
        
        $this->view('admin/dashboard', array(
            'activityLog' => $activityLog,
            'stats' => $stats,
            'userCount' => $userCount,
            'coordinatorCount' => $coordinatorCount
        ));
    }
}
