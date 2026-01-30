<?php

// Admin navigation pills (simple, app-like)

$baseUrl = isset($baseUrl) ? $baseUrl : '';

$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($requestUri, PHP_URL_PATH);
if (!$path) {
    $path = '/';
}

// Remove baseUrl prefix if present
if ($baseUrl !== '' && strpos($path, $baseUrl) === 0) {
    $path = substr($path, strlen($baseUrl));
    if ($path === '') {
        $path = '/';
    }
}

$active = function ($startsWith) use ($path) {
    return substr($path, 0, strlen($startsWith)) === $startsWith;
};

// Get pending request count for badge
$pendingRequestCount = 0;
if (isset($GLOBALS['pdo']) && $GLOBALS['pdo']) {
    try {
        $stmt = $GLOBALS['pdo']->query("SELECT COUNT(*) FROM schedule_requests WHERE status = 'pending'");
        $pendingRequestCount = (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        // Table might not exist yet
    }
}


$dashboardActive = $active('/admin') && !$active('/admin/schedules') && !$active('/admin/coordinators') && !$active('/admin/users') && !$active('/admin/requests') && !$active('/admin/replacements');
$usersActive = $active('/admin/users');
$schedulesActive = $active('/admin/schedules');
$requestsActive = $active('/admin/requests');
$replacementsActive = $active('/admin/replacements');
$coordinatorsActive = $active('/admin/coordinators');

?>

<div class="mb-3">
  <ul class="nav nav-pills flex-wrap gap-2">
    <li class="nav-item">
      <a class="nav-link <?php echo $dashboardActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">Dashboard</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo $usersActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">Users</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo $schedulesActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules">Jadwal</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo $requestsActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/requests">
        Request
        <?php if ($pendingRequestCount > 0): ?>
          <span class="badge bg-danger"><?php echo $pendingRequestCount; ?></span>
        <?php endif; ?>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo $coordinatorsActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators">Koordinator</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo $replacementsActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/replacements">Pengganti</a>
    </li>
    <li class="nav-item ms-auto">
      <a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/">Beranda</a>
    </li>
  </ul>
</div>
