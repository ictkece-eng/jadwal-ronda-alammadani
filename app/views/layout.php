<?php

use App\Core\Auth;
use App\Core\Flash;

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$title = isset($title) ? $title : $appName;

$flashSuccess = Flash::get('success');
$flashError = Flash::get('error');

$user = Auth::user();
$role = Auth::role();

?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0d6efd">
  <title><?php echo htmlspecialchars($title); ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --dark-gradient: linear-gradient(135deg, #232526 0%, #414345 100%);
    }
    
    body { 
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
      min-height: 100vh;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }
    
    .app-shell { max-width: 980px; }
    .bottom-nav { 
      position: sticky; 
      bottom: 0; 
      z-index: 1020;
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.95) !important;
    }
    
    .card-soft { 
      border: 0; 
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      overflow: hidden;
    }
    .card-soft:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    /* Card variants with gradients */
    .card-welcome {
      background: var(--primary-gradient);
      color: white;
    }
    .card-welcome .text-muted { color: rgba(255,255,255,0.8) !important; }
    .card-welcome .badge { background: rgba(255,255,255,0.2) !important; color: white; }
    
    .card-today {
      background: var(--success-gradient);
      color: white;
    }
    .card-today .text-muted { color: rgba(255,255,255,0.8) !important; }
    
    .card-today-alert {
      background: var(--warning-gradient);
      color: white;
    }
    .card-today-alert .text-muted { color: rgba(255,255,255,0.8) !important; }
    
    .card-schedule {
      background: white;
      border-left: 4px solid #667eea;
    }
    
    .card-coordinator {
      background: white;
      border-left: 4px solid #11998e;
    }
    
    .card-nav {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .badge-soft { 
      background: rgba(102, 126, 234, 0.15); 
      color: #667eea;
      font-weight: 500;
    }
    
    /* Modern navbar */
    .navbar {
      background: var(--primary-gradient) !important;
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }
    .navbar-brand {
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    
    /* Modern buttons */
    .btn {
      border-radius: 12px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .btn-primary {
      background: var(--primary-gradient);
      border: none;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
    }
    
    .btn-success {
      background: var(--success-gradient);
      border: none;
    }
    
    .btn-warning {
      background: linear-gradient(135deg, #f5af19 0%, #f12711 100%);
      border: none;
      color: white;
    }
    .btn-warning:hover { color: white; }
    
    .btn-outline-primary {
      border-color: #667eea;
      color: #667eea;
    }
    .btn-outline-primary:hover {
      background: var(--primary-gradient);
      border-color: transparent;
    }
    
    /* Form controls */
    .form-control, .form-select {
      border-radius: 12px;
      border: 2px solid #e9ecef;
      padding: 12px 16px;
      transition: all 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    /* Table styling */
    .table {
      border-radius: 12px;
      overflow: hidden;
    }
    .table th {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-weight: 600;
      color: #495057;
      border: none;
    }
    .table td {
      border-color: #f1f3f4;
      vertical-align: middle;
    }
    .table-primary {
      background: rgba(102, 126, 234, 0.1) !important;
    }
    
    /* Alerts */
    .alert {
      border-radius: 12px;
      border: none;
    }
    .alert-success {
      background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
      color: #0d6955;
    }
    .alert-danger {
      background: linear-gradient(135deg, rgba(245, 87, 108, 0.1) 0%, rgba(240, 147, 251, 0.1) 100%);
      color: #a71d2a;
    }
    
    /* Coordinator cards */
    .coordinator-item {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      border-radius: 12px;
      padding: 16px;
      border-left: 4px solid #11998e;
      transition: all 0.2s ease;
    }
    .coordinator-item:hover {
      transform: translateX(4px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    /* Bottom nav styling */
    .bottom-nav .btn {
      border-radius: 20px;
      padding: 8px 16px;
    }
    
    /* Badge improvements */
    .badge {
      border-radius: 8px;
      font-weight: 500;
      padding: 6px 10px;
    }
    .badge.bg-primary {
      background: var(--primary-gradient) !important;
    }
    .badge.bg-success {
      background: var(--success-gradient) !important;
    }
    .badge.bg-danger {
      background: var(--warning-gradient) !important;
    }
    
    /* Login card special */
    .card-login {
      background: white;
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }
    
    /* Icon styling */
    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }
    .icon-circle.primary { background: var(--primary-gradient); color: white; }
    .icon-circle.success { background: var(--success-gradient); color: white; }
    .icon-circle.warning { background: var(--warning-gradient); color: white; }
    
    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 4px;
    }
    
    /* App Header */
    .app-header {
      background: var(--primary-gradient);
      color: white;
      padding: 16px 0;
      text-align: center;
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
      position: sticky;
      top: 0;
      z-index: 1020;
    }
    .app-header h1 {
      font-size: 1.25rem;
      font-weight: 700;
      margin: 0;
      letter-spacing: -0.5px;
    }
    
    /* Improved Bottom Navigation */
    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 1030;
      background: white !important;
      box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
      padding: 6px 0 8px 0;
    }
    .bottom-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-decoration: none;
      color: #6c757d;
      font-size: 11px;
      padding: 4px 10px;
      border-radius: 10px;
      transition: all 0.2s ease;
    }
    .bottom-nav-item i {
      font-size: 18px;
      margin-bottom: 1px;
    }
    .bottom-nav-item:hover, .bottom-nav-item.active {
      color: #667eea;
      background: rgba(102, 126, 234, 0.1);
    }
    .bottom-nav-item.logout {
      color: #dc3545;
    }
    .bottom-nav-item.logout:hover {
      color: #dc3545;
      background: rgba(220, 53, 69, 0.1);
    }
    
    /* Add padding bottom to main content for fixed bottom nav */
    main {
      padding-bottom: 60px !important;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    
    /* Extra Small devices (phones, less than 576px) */
    @media (max-width: 575.98px) {
      .app-header h1 {
        font-size: 1rem;
      }
      .app-header {
        padding: 12px 0;
      }
      
      .card-soft {
        border-radius: 12px;
      }
      
      .card-body {
        padding: 1rem;
      }
      
      h1.h4, .h4 {
        font-size: 1.1rem;
      }
      h2.h5, .h5 {
        font-size: 1rem;
      }
      
      .btn {
        padding: 8px 12px;
        font-size: 0.875rem;
      }
      .btn-sm {
        padding: 4px 8px;
        font-size: 0.75rem;
      }
      
      .table {
        font-size: 0.85rem;
      }
      .table th, .table td {
        padding: 0.5rem;
      }
      
      .badge {
        font-size: 0.7rem;
        padding: 4px 6px;
      }
      
      .bottom-nav-item {
        font-size: 9px;
        padding: 3px 6px;
      }
      .bottom-nav-item i {
        font-size: 16px;
      }
      
      .icon-circle {
        width: 50px;
        height: 50px;
        font-size: 20px;
      }
      
      /* Hide less important columns on mobile */
      .hide-mobile {
        display: none !important;
      }
    }
    
    /* Small devices (landscape phones, 576px and up) */
    @media (min-width: 576px) and (max-width: 767.98px) {
      .app-header h1 {
        font-size: 1.15rem;
      }
      
      .bottom-nav-item {
        font-size: 10px;
        padding: 3px 8px;
      }
      .bottom-nav-item i {
        font-size: 18px;
      }
    }
    
    /* Medium devices (tablets, 768px and up) */
    @media (min-width: 768px) and (max-width: 991.98px) {
      .app-shell {
        max-width: 720px;
      }
      
      .bottom-nav-item {
        padding: 4px 12px;
      }
    }
    
    /* Large devices (desktops, 992px and up) */
    @media (min-width: 992px) {
      .app-shell {
        max-width: 960px;
      }
      
      .card-soft:hover {
        transform: translateY(-4px);
      }
      
      /* Show table with full columns on desktop */
      .table th, .table td {
        padding: 0.75rem;
      }
    }
    
    /* Extra large devices (large desktops, 1200px and up) */
    @media (min-width: 1200px) {
      .app-shell {
        max-width: 1140px;
      }
    }
    
    /* Touch-friendly styles for mobile */
    @media (hover: none) and (pointer: coarse) {
      .btn {
        min-height: 44px;
        min-width: 44px;
      }
      .btn-sm {
        min-height: 36px;
        min-width: 36px;
      }
      
      .bottom-nav-item {
        min-height: 48px;
      }
      
      .form-control, .form-select {
        min-height: 48px;
        font-size: 16px; /* Prevents iOS zoom on focus */
      }
      
      /* Larger touch targets */
      .table td a, .table td button {
        min-width: 40px;
        min-height: 40px;
      }
    }
    
    /* Print styles */
    @media print {
      .app-header,
      .bottom-nav,
      .btn,
      form {
        display: none !important;
      }
      
      main {
        padding-bottom: 0 !important;
      }
      
      .card-soft {
        box-shadow: none;
        border: 1px solid #ddd;
      }
    }
    
    /* Dark mode support (if user prefers) */
    @media (prefers-color-scheme: dark) {
      /* Keep light mode for now - uncomment below for dark mode
      body {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        color: #e4e4e4;
      }
      .card-soft {
        background: #1f2937;
        color: #e4e4e4;
      }
      */
    }
    
    /* Reduce motion for accessibility */
    @media (prefers-reduced-motion: reduce) {
      .card-soft,
      .btn,
      .bottom-nav-item {
        transition: none;
      }
      .card-soft:hover {
        transform: none;
      }
    }
    
    /* Landscape orientation on mobile */
    @media (max-height: 500px) and (orientation: landscape) {
      .app-header {
        padding: 8px 0;
      }
      .app-header h1 {
        font-size: 1rem;
      }
      .bottom-nav {
        padding: 4px 0 8px 0;
      }
      main {
        padding-top: 0.5rem !important;
        padding-bottom: 60px !important;
      }
    }
  </style>
</head>
<body>

<!-- Simple App Header -->
<header class="app-header">
  <div class="container app-shell">
    <h1><i class="bi bi-shield-check me-2"></i><?php echo htmlspecialchars($appName); ?></h1>
  </div>
</header>

<main class="container app-shell py-4">
  <?php if ($flashSuccess): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($flashSuccess); ?></div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($flashError); ?></div>
  <?php endif; ?>

  <?php require $contentView; ?>
</main>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
  <div class="container app-shell">
    <div class="d-flex justify-content-around align-items-center">
      <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/">
        <i class="bi bi-house-door-fill"></i>
        <span>Beranda</span>
      </a>
      <?php if (!$user): ?>
        <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/login">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Masuk</span>
        </a>
      <?php else: ?>
        <?php if ($role === 'coordinator'): ?>
          <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests">
            <i class="bi bi-clipboard-check"></i>
            <span>Approve</span>
          </a>
          <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/replacements">
            <i class="bi bi-arrow-repeat"></i>
            <span>Pengganti</span>
          </a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
          <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">
            <i class="bi bi-speedometer2"></i>
            <span>Admin</span>
          </a>
        <?php endif; ?>
        <?php if ($role === 'user' || $role === 'coordinator'): ?>
          <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/requests">
            <i class="bi bi-calendar-plus"></i>
            <span>Request</span>
          </a>
        <?php endif; ?>
        <?php if ($role === 'user' || $role === 'backup'): ?>
          <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/replacements">
            <i class="bi bi-arrow-repeat"></i>
            <span>Pengganti</span>
          </a>
        <?php endif; ?>
        <a class="bottom-nav-item" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">
          <i class="bi bi-box-arrow-right"></i>
          <span>Keluar</span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
